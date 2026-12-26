<?php

namespace App\Livewire\Admin\FlaggedResults;

use App\Models\FlaggedResult;
use App\Models\LecturerMessage;
use App\Models\ResolutionLog;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    public FlaggedResult $flaggedResult;
    public $review_notes = '';
    public $resolution_status = 'approved';
    public $notify_lecturer = false;
    public $new_ca_score;
    public $new_exam_score;

    public function mount(FlaggedResult $flaggedResult)
    {
        $this->flaggedResult = $flaggedResult->load('result.student', 'result.course.coordinator');
        $this->new_ca_score = $this->flaggedResult->result->ca_score;
        $this->new_exam_score = $this->flaggedResult->result->exam_score;
    }

    public function updatedResolutionStatus($value)
    {
        $this->notify_lecturer = ($value === 'rejected');
    }

    public function logResolution()
    {
        $rules = [
            'review_notes' => 'required|string|min:5',
            'resolution_status' => 'required|in:approved,rejected,investigating,correct_score',
        ];

        if ($this->resolution_status === 'correct_score') {
            $rules['new_ca_score'] = 'required|numeric|min:0|max:30';
            $rules['new_exam_score'] = 'required|numeric|min:0|max:70';
        }

        $this->validate($rules);

        $notes = $this->review_notes;
        $result = $this->flaggedResult->result;

        if ($this->resolution_status === 'correct_score') {
            $oldCa = $result->ca_score;
            $oldExam = $result->exam_score;

            // Recalculate
            $total = $this->new_ca_score + $this->new_exam_score;
            $grade = 'F'; $points = 0;
            if ($total >= 70) { $grade = 'A'; $points = 5; }
            elseif ($total >= 60) { $grade = 'B'; $points = 4; }
            elseif ($total >= 50) { $grade = 'C'; $points = 3; }
            elseif ($total >= 45) { $grade = 'D'; $points = 2; }
            elseif ($total >= 40) { $grade = 'E'; $points = 1; }

            $result->update([
                'ca_score' => $this->new_ca_score,
                'exam_score' => $this->new_exam_score,
                'total_score' => $total,
                'grade' => $grade,
                'points' => $points,
            ]);

            $notes = "Scores Corrected (CA: $oldCa -> {$this->new_ca_score}, Exam: $oldExam -> {$this->new_exam_score}). Reason: " . $notes;
        }

        $log = ResolutionLog::create([
            'flagged_result_id' => $this->flaggedResult->id,
            'review_notes' => $notes,
            'resolution_status' => $this->resolution_status,
            'reviewer_id' => Auth::id(),
        ]);

        if (in_array($this->resolution_status, ['approved', 'rejected', 'correct_score'])) {
            $this->flaggedResult->update(['is_resolved' => true]);
        }

        $flashMessage = 'Resolution logged successfully.';

        // Send resolution message to the course lecturer when lecturer action is needed
        if ($this->resolution_status === 'rejected' || $this->notify_lecturer) {
            $course = $result->course;
            $coordinator = $course?->coordinator;

            if ($coordinator) {
                $statusLabel = match ($this->resolution_status) {
                    'rejected' => 'Action Required (Result Rejected)',
                    'investigating' => 'Under Investigation — Lecturer Input Needed',
                    'correct_score' => 'Score Correction Notice',
                    default => 'Resolution Notice',
                };

                LecturerMessage::create([
                    'lecturer_id' => $coordinator->id,
                    'sender_id' => Auth::id(),
                    'flagged_result_id' => $this->flaggedResult->id,
                    'resolution_log_id' => $log->id,
                    'course_id' => $course->id,
                    'student_id' => $result->student_id,
                    'subject' => "{$statusLabel}: {$course->code} — {$this->flaggedResult->abnormality_type}",
                    'message' => $notes,
                    'is_read' => false,
                ]);

                $flashMessage = "Resolution logged and a message has been sent to {$coordinator->name}.";
            } else {
                $flashMessage = 'Resolution logged, but no lecturer is assigned as coordinator for this course to receive a message.';
            }
        }

        session()->flash('message', $flashMessage);
        return $this->redirectRoute('admin.abnormalities.show', $this->flaggedResult->id, navigate: true);
    }

    public function render()
    {
        $logs = ResolutionLog::where('flagged_result_id', $this->flaggedResult->id)
            ->with('reviewer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.flagged-results.show', [
            'logs' => $logs
        ])->layout('layouts.app');
    }
}
