<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Course;
use App\Models\AcademicSession;
use App\Models\CourseRegistration;

class Dashboard extends Component
{
    public const MAX_CREDIT_UNITS = 24;

    public $totalUsers = 0;
    public $totalCourses = 0;
    public $activeSessionName = 'None';
    public $cgpa = 0.0;
    public $totalUnits = 0;
    public $activeSessionUnits = 0;
    public $exceedsMaxUnits = false;
    public $unresolvedFlags = 0;
    public $unreadMessages = 0;

    public function mount()
    {
        $user = auth()->user();

        $session = AcademicSession::where('is_active', true)->first();
        if ($session) {
            $this->activeSessionName = $session->name . ' (' . ($session->semester == 1 ? 'First' : 'Second') . ' Semester)';
        }

        if ($user->hasRole(['admin', 'exam_officer'])) {
            $this->totalUsers = User::count();
            $this->totalCourses = Course::count();
            $this->unresolvedFlags = \App\Models\FlaggedResult::where('is_resolved', false)->count();
        }

        if ($user->hasRole(['lecturer', 'admin'])) {
            $this->unreadMessages = \App\Models\LecturerMessage::where('lecturer_id', $user->id)
                ->where('is_read', false)
                ->count();
        }

        if ($user->hasRole('student')) {
            $studentId = $user->student->id ?? null;
            if ($studentId) {
                $allResults = \App\Models\Result::with('course')->where('student_id', $studentId)->get();
                $totalPoints = 0;
                foreach ($allResults as $result) {
                    $units = (int) ($result->course->unit_load ?? 0);
                    $points = $result->points !== null
                        ? (float) $result->points
                        : match ($result->grade) {
                            'A' => 5.0,
                            'B' => 4.0,
                            'C' => 3.0,
                            'D' => 2.0,
                            'E' => 1.0,
                            default => 0.0,
                        };
                    $this->totalUnits += $units;
                    $totalPoints += ($points * $units);
                }
                if ($this->totalUnits > 0) {
                    $this->cgpa = round($totalPoints / $this->totalUnits, 2);
                }

                if ($session) {
                    $this->activeSessionUnits = (int) CourseRegistration::where('student_id', $studentId)
                        ->where('academic_session_id', $session->id)
                        ->join('courses', 'course_registrations.course_id', '=', 'courses.id')
                        ->sum('courses.unit_load');
                    $this->exceedsMaxUnits = $this->activeSessionUnits > self::MAX_CREDIT_UNITS;
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'maxCreditUnits' => self::MAX_CREDIT_UNITS,
        ])->layout('layouts.app');
    }
}
