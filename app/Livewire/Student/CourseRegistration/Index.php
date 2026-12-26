<?php

namespace App\Livewire\Student\CourseRegistration;

use Livewire\Component;
use App\Models\Course;
use App\Models\AcademicSession;
use App\Models\CourseRegistration;
use App\Models\Result;
use App\Services\ResultValidationService;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public const MAX_CREDIT_UNITS = 24;

    public $activeSession;
    public $selectedCourses = [];

    public function mount()
    {
        $this->activeSession = AcademicSession::where('is_active', true)->first();
        $student = Auth::user()->student;

        if ($this->activeSession && $student) {
            $this->selectedCourses = CourseRegistration::where('student_id', $student->id)
                ->where('academic_session_id', $this->activeSession->id)
                ->pluck('course_id')
                ->map(fn ($id) => (string) $id)
                ->toArray();
        }
    }

    public function registerCourses()
    {
        if (!$this->activeSession) {
            session()->flash('error', 'No active academic session found.');
            return;
        }

        $student = Auth::user()->student;
        if (!$student) {
            session()->flash('error', 'You do not have a student profile.');
            return;
        }

        $studentId = $student->id;
        $sessionId = $this->activeSession->id;

        $selectedIds = array_map('intval', $this->selectedCourses);

        // Get currently registered courses
        $currentlyRegistered = CourseRegistration::where('student_id', $studentId)
            ->where('academic_session_id', $sessionId)
            ->pluck('course_id')
            ->toArray();

        // Find courses to add and courses to remove
        $toAdd = array_diff($selectedIds, $currentlyRegistered);
        $toRemove = array_diff($currentlyRegistered, $selectedIds);

        // Add new registrations
        foreach ($toAdd as $courseId) {
            CourseRegistration::create([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'academic_session_id' => $sessionId,
            ]);
        }

        // Remove unselected courses
        if (!empty($toRemove)) {
            CourseRegistration::where('student_id', $studentId)
                ->where('academic_session_id', $sessionId)
                ->whereIn('course_id', $toRemove)
                ->delete();
        }

        $totalUnits = (int) Course::whereIn('id', $selectedIds)->sum('unit_load');

        if ($totalUnits > self::MAX_CREDIT_UNITS) {
            // If the student already has a result in this session, trigger validation to create the flag immediately
            $existingResult = Result::where('student_id', $studentId)
                ->where('academic_session_id', $sessionId)
                ->first();
            if ($existingResult) {
                ResultValidationService::validate($existingResult);
            }

            session()->flash(
                'warning',
                "Course registration saved, but your total credit units ({$totalUnits} units) exceed the maximum allowed limit of " . self::MAX_CREDIT_UNITS . " units. Your registration has been flagged for review."
            );
        } else {
            session()->flash(
                'message',
                "Course registration updated successfully. Total registered credit units: {$totalUnits} / " . self::MAX_CREDIT_UNITS . "."
            );
        }
    }

    public function render()
    {
        $student = Auth::user()->student;
        $studentLevel = $student ? $student->level : 0;

        $courses = Course::where('level', '<=', $studentLevel)->orderBy('level', 'desc')->orderBy('code')->get();
        $selectedIds = array_map('intval', $this->selectedCourses);
        $totalSelectedUnits = (int) $courses->whereIn('id', $selectedIds)->sum('unit_load');
        $exceedsMaxUnits = $totalSelectedUnits > self::MAX_CREDIT_UNITS;

        return view('livewire.student.course-registration.index', [
            'courses' => $courses,
            'totalSelectedUnits' => $totalSelectedUnits,
            'maxCreditUnits' => self::MAX_CREDIT_UNITS,
            'exceedsMaxUnits' => $exceedsMaxUnits,
        ])->layout('layouts.app');
    }
}
