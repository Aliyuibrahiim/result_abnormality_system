<?php

namespace App\Livewire\Lecturer\Messages;

use App\Models\LecturerMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public $filter = 'all'; // all, unread, read

    public function markAsRead($messageId)
    {
        $message = LecturerMessage::where('id', $messageId)
            ->where('lecturer_id', Auth::id())
            ->first();

        if ($message && !$message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    public function markAsUnread($messageId)
    {
        $message = LecturerMessage::where('id', $messageId)
            ->where('lecturer_id', Auth::id())
            ->first();

        if ($message && $message->is_read) {
            $message->update([
                'is_read' => false,
                'read_at' => null,
            ]);
        }
    }

    public function markAllAsRead()
    {
        LecturerMessage::where('lecturer_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        session()->flash('message', 'All resolution messages marked as read.');
    }

    public function render()
    {
        $baseQuery = LecturerMessage::with([
            'sender',
            'course',
            'student',
            'flaggedResult.result',
            'resolutionLog',
        ])->where('lecturer_id', Auth::id());

        $totalCount = (clone $baseQuery)->count();
        $unreadCount = (clone $baseQuery)->where('is_read', false)->count();
        $readCount = $totalCount - $unreadCount;

        $query = clone $baseQuery;
        if ($this->filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($this->filter === 'read') {
            $query->where('is_read', true);
        }

        $messages = $query->orderBy('is_read', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.lecturer.messages.index', [
            'messages' => $messages,
            'totalCount' => $totalCount,
            'unreadCount' => $unreadCount,
            'readCount' => $readCount,
        ])->layout('layouts.app');
    }
}
