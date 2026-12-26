<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturerMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'lecturer_id',
        'sender_id',
        'flagged_result_id',
        'resolution_log_id',
        'course_id',
        'student_id',
        'subject',
        'message',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function flaggedResult()
    {
        return $this->belongsTo(FlaggedResult::class);
    }

    public function resolutionLog()
    {
        return $this->belongsTo(ResolutionLog::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
