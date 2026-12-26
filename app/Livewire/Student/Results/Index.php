<?php

namespace App\Livewire\Student\Results;

use Livewire\Component;
use App\Models\AcademicSession;
use App\Models\CourseRegistration;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public const MAX_CREDIT_UNITS = 24;

    public $sessions = [];
    public $selectedSessionId;
    public $results = [];
    public $gpa = 0.0;
    public $cgpa = 0.0;
    public $sessionUnits = 0;
    public $registeredSessionUnits = 0;
    public $totalCumulativeUnits = 0;
    public $exceedsMaxUnits = false;

    public function mount()
    {
        $this->sessions = AcademicSession::orderBy('name', 'desc')->orderBy('semester', 'desc')->get();
        $activeSession = AcademicSession::where('is_active', true)->first();
        if ($activeSession) {
            $this->selectedSessionId = $activeSession->id;
        } elseif ($this->sessions->isNotEmpty()) {
            $this->selectedSessionId = $this->sessions->first()->id;
        }

        $this->loadResults();
        $this->calculateCGPA();
    }

    public function updatedSelectedSessionId()
    {
        $this->loadResults();
    }

    private function resolvePoints(Result $result): float
    {
        if ($result->points !== null) {
            return (float) $result->points;
        }

        return match ($result->grade) {
            'A' => 5.0,
            'B' => 4.0,
            'C' => 3.0,
            'D' => 2.0,
            'E' => 1.0,
            default => 0.0,
        };
    }

    public function loadResults()
    {
        $studentId = Auth::user()->student->id ?? null;

        if ($this->selectedSessionId && $studentId) {
            $this->results = Result::with('course')
                ->where('student_id', $studentId)
                ->where('academic_session_id', $this->selectedSessionId)
                ->get();

            $totalUnits = 0;
            $totalPoints = 0;
            foreach ($this->results as $result) {
                $units = (int) ($result->course->unit_load ?? 0);
                $totalUnits += $units;
                $totalPoints += ($this->resolvePoints($result) * $units);
            }

            $this->sessionUnits = $totalUnits;
            $this->gpa = $totalUnits > 0 ? round($totalPoints / $totalUnits, 2) : 0.0;

            $this->registeredSessionUnits = (int) CourseRegistration::where('student_id', $studentId)
                ->where('academic_session_id', $this->selectedSessionId)
                ->join('courses', 'course_registrations.course_id', '=', 'courses.id')
                ->sum('courses.unit_load');

            $effectiveUnits = max($this->sessionUnits, $this->registeredSessionUnits);
            $this->exceedsMaxUnits = $effectiveUnits > self::MAX_CREDIT_UNITS;
        } else {
            $this->results = collect();
            $this->gpa = 0.0;
            $this->sessionUnits = 0;
            $this->registeredSessionUnits = 0;
            $this->exceedsMaxUnits = false;
        }
    }

    public function calculateCGPA()
    {
        $studentId = Auth::user()->student->id ?? null;

        if (!$studentId) {
            $this->cgpa = 0.0;
            $this->totalCumulativeUnits = 0;
            return;
        }

        $allResults = Result::with('course')
            ->where('student_id', $studentId)
            ->get();

        $totalUnits = 0;
        $totalPoints = 0;
        foreach ($allResults as $result) {
            $units = (int) ($result->course->unit_load ?? 0);
            $totalUnits += $units;
            $totalPoints += ($this->resolvePoints($result) * $units);
        }

        $this->totalCumulativeUnits = $totalUnits;
        $this->cgpa = $totalUnits > 0 ? round($totalPoints / $totalUnits, 2) : 0.0;
    }

    public function render()
    {
        return view('livewire.student.results.index', [
            'maxCreditUnits' => self::MAX_CREDIT_UNITS,
        ])->layout('layouts.app');
    }
}
