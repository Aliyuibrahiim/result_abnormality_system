<div>
    <x-slot name="header">
        Resolution Messages
    </x-slot>

    <style>
        .lm-wrap {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .lm-flash {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.25rem;
            border-radius: 0.875rem;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .lm-header {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .lm-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .lm-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0.25rem 0 0 0;
        }

        .lm-header-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .lm-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 0.75rem;
            gap: 2px;
        }

        .lm-tab {
            border: none;
            background: transparent;
            padding: 0.45rem 0.9rem;
            border-radius: 0.55rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.15s ease;
        }

        .lm-tab.is-active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .lm-tab.is-active-red {
            background: #dc2626;
            color: #ffffff;
        }

        .lm-count {
            font-size: 0.7rem;
            padding: 1px 6px;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.07);
        }

        .lm-tab.is-active-red .lm-count {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .lm-mark-all {
            padding: 0.5rem 0.95rem;
            border-radius: 0.65rem;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .lm-mark-all:hover {
            background: #dbeafe;
        }

        .lm-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .lm-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.125rem;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .lm-card.is-unread {
            border-left: 4px solid #dc2626;
            background: linear-gradient(180deg, #ffffff 0%, #fffafa 100%);
            box-shadow: 0 4px 16px -8px rgba(220, 38, 38, 0.15);
        }

        .lm-card-top {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .lm-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.4rem;
        }

        .lm-badge-unread {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.65rem;
            border-radius: 9999px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .lm-badge-read {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .lm-badge-course {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 0.45rem;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .lm-subject {
            font-family: 'Outfit', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .lm-time {
            font-size: 0.75rem;
            color: #94a3b8;
            white-space: nowrap;
        }

        .lm-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 0.75rem;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            margin-bottom: 1rem;
        }

        @media (max-width: 640px) {
            .lm-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        .lm-meta-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 0.2rem;
        }

        .lm-meta-value {
            font-size: 0.825rem;
            font-weight: 600;
            color: #1e293b;
        }

        .lm-message-box {
            padding: 0.9rem 1.1rem;
            border-radius: 0.75rem;
            background: #f8fafc;
            border-left: 3px solid #2563eb;
            color: #334155;
            font-size: 0.875rem;
            line-height: 1.55;
            margin-bottom: 1rem;
        }

        .lm-card-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-top: 0.85rem;
            border-top: 1px solid #f1f5f9;
        }

        .lm-sender {
            font-size: 0.78rem;
            color: #64748b;
        }

        .lm-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .lm-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.95rem;
            border-radius: 0.6rem;
            background: #2563eb;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .lm-btn-primary:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .lm-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 0.85rem;
            border-radius: 0.6rem;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .lm-btn-secondary:hover {
            background: #e2e8f0;
        }

        .lm-empty {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 3.5rem 1.5rem;
            text-align: center;
            color: #64748b;
        }
    </style>

    <div class="lm-wrap">
        @if (session()->has('message'))
            <div class="lm-flash">
                <svg style="width:18px;height:18px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('message') }}</span>
            </div>
        @endif

        <div class="lm-header">
            <div>
                <h2 class="lm-title">Resolution Messages</h2>
                <p class="lm-subtitle">Messages from Admins and Exam Officers regarding flagged results that need your attention.</p>
            </div>

            <div class="lm-header-right">
                <div class="lm-tabs">
                    <button type="button" wire:click="$set('filter', 'all')" class="lm-tab {{ $filter === 'all' ? 'is-active' : '' }}">
                        All <span class="lm-count">{{ $totalCount }}</span>
                    </button>
                    <button type="button" wire:click="$set('filter', 'unread')" class="lm-tab {{ $filter === 'unread' ? 'is-active-red' : '' }}">
                        Unread <span class="lm-count">{{ $unreadCount }}</span>
                    </button>
                    <button type="button" wire:click="$set('filter', 'read')" class="lm-tab {{ $filter === 'read' ? 'is-active' : '' }}">
                        Read <span class="lm-count">{{ $readCount }}</span>
                    </button>
                </div>

                @if ($unreadCount > 0)
                    <button type="button" wire:click="markAllAsRead" class="lm-mark-all">
                        Mark All as Read
                    </button>
                @endif
            </div>
        </div>

        @if ($messages->isNotEmpty())
            <div class="lm-list">
                @foreach ($messages as $msg)
                    @php
                        $res = $msg->flaggedResult?->result;
                    @endphp
                    <div class="lm-card {{ !$msg->is_read ? 'is-unread' : '' }}">
                        <div class="lm-card-top">
                            <div>
                                <div class="lm-badges">
                                    @if (!$msg->is_read)
                                        <span class="lm-badge-unread">
                                            <span style="width:6px;height:6px;border-radius:9999px;background:#dc2626;"></span>
                                            Unread
                                        </span>
                                    @else
                                        <span class="lm-badge-read">Read</span>
                                    @endif

                                    @if ($msg->course)
                                        <span class="lm-badge-course">
                                            {{ $msg->course->code }} &mdash; {{ $msg->course->title }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="lm-subject">{{ $msg->subject }}</h3>
                            </div>
                            <span class="lm-time">{{ $msg->created_at->format('M d, Y · h:i A') }}</span>
                        </div>

                        <div class="lm-meta-grid">
                            <div>
                                <div class="lm-meta-label">Student</div>
                                <div class="lm-meta-value">
                                    {{ $msg->student->first_name ?? '' }} {{ $msg->student->last_name ?? '' }}
                                    <span style="display:block;font-size:0.72rem;color:#64748b;font-weight:500;">{{ $msg->student->matric_no ?? '' }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="lm-meta-label">Flagged Issue</div>
                                <div class="lm-meta-value" style="color:#dc2626;">
                                    {{ $msg->flaggedResult->abnormality_type ?? 'Result Issue' }}
                                </div>
                            </div>
                            <div>
                                <div class="lm-meta-label">Recorded Scores</div>
                                <div class="lm-meta-value">
                                    CA: {{ $res->ca_score ?? '-' }} &nbsp;|&nbsp; Exam: {{ $res->exam_score ?? '-' }} &nbsp;|&nbsp; Total: {{ $res->total_score ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="lm-message-box">
                            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#2563eb;margin-bottom:0.3rem;">
                                Resolution Note / Instructions
                            </div>
                            {{ $msg->message }}
                        </div>

                        <div class="lm-card-footer">
                            <span class="lm-sender">
                                Sent by <strong>{{ $msg->sender->name ?? 'Exam Officer' }}</strong>
                                @if ($msg->is_read && $msg->read_at)
                                    &middot; Read {{ $msg->read_at->diffForHumans() }}
                                @endif
                            </span>

                            <div class="lm-actions">
                                @if ($msg->course_id)
                                    <a href="{{ route('lecturer.result-upload', ['course' => $msg->course_id]) }}"
                                        wire:click="markAsRead({{ $msg->id }})"
                                        class="lm-btn-primary" wire:navigate>
                                        Update Score in Result Upload &rarr;
                                    </a>
                                @endif

                                @if (!$msg->is_read)
                                    <button type="button" wire:click="markAsRead({{ $msg->id }})" class="lm-btn-secondary">
                                        Mark as Read
                                    </button>
                                @else
                                    <button type="button" wire:click="markAsUnread({{ $msg->id }})" class="lm-btn-secondary">
                                        Mark as Unread
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="lm-empty">
                <p style="font-size:1rem;font-weight:700;color:#334155;margin:0;">No resolution messages</p>
                <p style="font-size:0.85rem;color:#94a3b8;margin:0.35rem 0 0 0;">
                    When an Admin or Exam Officer flags a result requiring your action, the message will appear here.
                </p>
            </div>
        @endif
    </div>
</div>
