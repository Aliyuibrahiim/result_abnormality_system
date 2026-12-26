<?php

namespace App\Livewire\Admin\CreditUnits;

use App\Models\AcademicSession;
use App\Models\FlaggedResult;
use App\Models\Result;
use App\Models\Student;
use App\Services\ResultValidationService;
use Livewire\Component;

class Index extends Component
{
    public const MAX_CREDIT_UNITS = 24;

    public $sessions = [];
    public $selectedSessionId = '';
    public $search = '';
    public $statusFilter = 'all'; // all, flagged, normal
    public $levelFilter = '';

    public function mount()
    {
        $this->sessions = AcademicSession::orderBy('name', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        $activeSession = AcademicSession::where('is_active', true)->first();
        if ($activeSession) {
            $this->selectedSessionId = $activeSession->id;
        } elseif ($this->sessions->isNotEmpty()) {
            $this->selectedSessionId = $this->sessions->first()->id;
        }
    }

    public function flagOverloadedStudents()
    {
        if (!$this->selectedSessionId) {
            return;
        }

        $students = Student::with([
            'courseRegistrations' => fn ($q) => $q->where('academic_session_id', $this->selectedSessionId)->with('course'),
        ])->get();

        $newlyFlagged = 0;
        $overloadedWithoutResults = 0;

        foreach ($students as $student) {
            $totalUnits = (int) $student->courseRegistrations->sum(fn ($reg) => $reg->course->unit_load ?? 0);

            if ($totalUnits > self::MAX_CREDIT_UNITS) {
                $firstResult = Result::where('student_id', $student->id)
                    ->where('academic_session_id', $this->selectedSessionId)
                    ->first();

                if ($firstResult) {
                    $alreadyFlagged = FlaggedResult::whereHas('result', function ($q) use ($student) {
                        $q->where('student_id', $student->id)
                          ->where('academic_session_id', $this->selectedSessionId);
                    })->where('abnormality_type', 'Exceeded Maximum Credit Units')->exists();

                    if (!$alreadyFlagged) {
                        ResultValidationService::validate($firstResult);
                        $newlyFlagged++;
                    }
                } else {
                    $overloadedWithoutResults++;
                }
            }
        }

        if ($newlyFlagged > 0) {
            session()->flash('message', "Flagged {$newlyFlagged} overloaded student(s) in the Flagged Results queue.");
        } elseif ($overloadedWithoutResults > 0) {
            session()->flash('message', "Overloaded students are highlighted below. {$overloadedWithoutResults} overloaded student(s) have no uploaded results yet to attach a result flag.");
        } else {
            session()->flash('message', 'All overloaded students with results are already flagged in the Flagged Results queue.');
        }
    }

    public function render()
    {
        $sessionId = $this->selectedSessionId;

        $students = Student::with([
            'user',
            'courseRegistrations' => fn ($q) => $q->where('academic_session_id', $sessionId)->with('course'),
            'results' => fn ($q) => $q->where('academic_session_id', $sessionId)->with(['course', 'flaggedResults']),
        ])->get();

        $studentRows = $students->map(function ($student) {
            $registrations = $student->courseRegistrations;
            $registeredUnits = (int) $registrations->sum(fn ($reg) => $reg->course->unit_load ?? 0);
            $resultUnits = (int) $student->results->sum(fn ($res) => $res->course->unit_load ?? 0);
            $totalUnits = max($registeredUnits, $resultUnits);

            $courses = $registrations->isNotEmpty()
                ? $registrations->map(fn ($reg) => $reg->course)->filter()
                : $student->results->map(fn ($res) => $res->course)->filter();

            $flagRecord = null;
            foreach ($student->results as $res) {
                $found = $res->flaggedResults->firstWhere('abnormality_type', 'Exceeded Maximum Credit Units');
                if ($found) {
                    $flagRecord = $found;
                    break;
                }
            }

            $exceedsLimit = $totalUnits > self::MAX_CREDIT_UNITS;

            return (object) [
                'student' => $student,
                'courses' => $courses,
                'course_count' => $courses->count(),
                'total_units' => $totalUnits,
                'exceeds_limit' => $exceedsLimit,
                'excess_units' => max(0, $totalUnits - self::MAX_CREDIT_UNITS),
                'flag_record' => $flagRecord,
            ];
        })->sortByDesc('total_units')->values();

        // Overall stats for the selected session (before search/status filtering)
        $totalStudents = $studentRows->count();
        $flaggedCount = $studentRows->where('exceeds_limit', true)->count();
        $withinLimitCount = $totalStudents - $flaggedCount;

        // Apply filters
        $filtered = $studentRows->filter(function ($row) {
            if ($this->levelFilter !== '' && (string) $row->student->level !== (string) $this->levelFilter) {
                return false;
            }

            if ($this->statusFilter === 'flagged' && !$row->exceeds_limit) {
                return false;
            }

            if ($this->statusFilter === 'normal' && $row->exceeds_limit) {
                return false;
            }

            if ($this->search !== '') {
                $needle = mb_strtolower($this->search);
                $haystack = mb_strtolower(
                    ($row->student->first_name ?? '') . ' ' .
                    ($row->student->last_name ?? '') . ' ' .
                    ($row->student->matric_no ?? '') . ' ' .
                    ($row->student->user->email ?? '')
                );
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        $selectedSession = $this->sessions->firstWhere('id', $this->selectedSessionId);
        $selectedSessionLabel = $selectedSession
            ? $selectedSession->name . ' — ' . ($selectedSession->semester == 1 ? 'First Semester' : 'Second Semester')
            : 'All Sessions';

        return view('livewire.admin.credit-units.index', [
            'rows' => $filtered,
            'maxCreditUnits' => self::MAX_CREDIT_UNITS,
            'totalStudents' => $totalStudents,
            'flaggedCount' => $flaggedCount,
            'withinLimitCount' => $withinLimitCount,
            'selectedSessionLabel' => $selectedSessionLabel,
        ])->layout('layouts.app');
    }
}
