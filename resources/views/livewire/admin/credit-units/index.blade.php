<div>
    <x-slot name="header">
        Student Credit Units
    </x-slot>

    <style>
        .cu-wrap {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* Flash Alert */
        .cu-flash {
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

        /* Page Header Card */
        .cu-header-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
        }

        .cu-header-meta {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-bottom: 0.5rem;
            flex-wrap: wrap;
        }

        .cu-session-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .cu-session-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #2563eb;
        }

        .cu-policy-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .cu-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.625rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
            margin: 0;
        }

        .cu-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0.35rem 0 0 0;
        }

        .cu-header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .cu-alert-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0.95rem;
            border-radius: 0.75rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 0.8125rem;
            font-weight: 700;
        }

        .cu-ok-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0.95rem;
            border-radius: 0.75rem;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 0.8125rem;
            font-weight: 700;
        }

        .cu-sync-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.1rem;
            border-radius: 0.75rem;
            background: #dc2626;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25);
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .cu-sync-btn:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        /* KPI Grid */
        .cu-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        @media (max-width: 1024px) {
            .cu-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .cu-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .cu-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.25rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
            text-align: left;
            width: 100%;
        }

        .cu-kpi-card.clickable {
            cursor: pointer;
        }

        .cu-kpi-card.clickable:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -10px rgba(15, 23, 42, 0.12);
        }

        .cu-kpi-card.active-emerald {
            border-color: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.18);
        }

        .cu-kpi-card.active-red {
            border-color: #ef4444;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.18);
        }

        .cu-kpi-card.flagged-tint {
            background: linear-gradient(180deg, #ffffff 0%, #fff5f5 100%);
            border-color: #fecaca;
        }

        .cu-kpi-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin: 0;
        }

        .cu-kpi-value {
            font-family: 'Outfit', sans-serif;
            font-size: 1.875rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.15;
            margin: 0.35rem 0 0.2rem 0;
        }

        .cu-kpi-sub {
            font-size: 0.75rem;
            color: #94a3b8;
            margin: 0;
        }

        .cu-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cu-kpi-icon svg {
            width: 22px;
            height: 22px;
        }

        /* Main Table Card */
        .cu-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 12px 30px -16px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .cu-toolbar {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: #fafcff;
        }

        .cu-tabs {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 0.75rem;
            gap: 2px;
        }

        .cu-tab {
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

        .cu-tab:hover {
            color: #0f172a;
        }

        .cu-tab.is-active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .cu-tab.is-active-red {
            background: #dc2626;
            color: #ffffff;
            box-shadow: 0 1px 4px rgba(220, 38, 38, 0.3);
        }

        .cu-tab.is-active-green {
            background: #059669;
            color: #ffffff;
            box-shadow: 0 1px 4px rgba(5, 150, 105, 0.3);
        }

        .cu-tab-count {
            font-size: 0.7rem;
            padding: 1px 6px;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.07);
        }

        .cu-tab.is-active-red .cu-tab-count,
        .cu-tab.is-active-green .cu-tab-count {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .cu-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.625rem;
        }

        .cu-search-box {
            position: relative;
            min-width: 220px;
        }

        .cu-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
        }

        .cu-input,
        .cu-select {
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 0.65rem;
            background: #ffffff;
            color: #1e293b;
            font-size: 0.8125rem;
            padding: 0 0.75rem;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cu-input {
            padding-left: 2.25rem;
            width: 100%;
        }

        .cu-input:focus,
        .cu-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* Table */
        .cu-table-wrap {
            overflow-x: auto;
        }

        .cu-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .cu-table thead th {
            padding: 0.85rem 1.25rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .cu-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.12s ease;
        }

        .cu-table tbody tr:last-child {
            border-bottom: none;
        }

        .cu-table tbody tr:hover {
            background: #f8fafc;
        }

        .cu-table tbody tr.cu-row-flagged {
            background: #fff7f7;
        }

        .cu-table tbody tr.cu-row-flagged:hover {
            background: #fef2f2;
        }

        .cu-table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
        }

        .cu-student-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            white-space: nowrap;
        }

        .cu-avatar {
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            flex-shrink: 0;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }

        .cu-avatar.is-flagged {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .cu-student-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.3;
        }

        .cu-matric {
            font-size: 0.75rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #64748b;
        }

        .cu-level-badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 0.5rem;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .cu-courses-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
            max-width: 380px;
        }

        .cu-course-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.55rem;
            border-radius: 0.45rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.75rem;
            color: #1e293b;
            font-weight: 600;
        }

        .cu-course-unit {
            color: #2563eb;
            font-weight: 700;
        }

        /* Progress Load Cell */
        .cu-load-wrap {
            min-width: 170px;
        }

        .cu-load-top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 0.4rem;
        }

        .cu-load-num {
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
        }

        .cu-load-num.is-flagged {
            color: #dc2626;
        }

        .cu-load-max {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .cu-load-courses {
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 600;
        }

        .cu-progress-track {
            width: 100%;
            height: 7px;
            border-radius: 9999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .cu-progress-fill {
            height: 100%;
            border-radius: 9999px;
            transition: width 0.25s ease;
        }

        /* Status Badges */
        .cu-status-flagged {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .cu-status-ok {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .cu-status-empty {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Action Buttons */
        .cu-btn-review {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border-radius: 0.6rem;
            background: #dc2626;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.15s ease;
        }

        .cu-btn-review:hover {
            background: #b91c1c;
            color: #ffffff;
        }

        .cu-btn-create-flag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border-radius: 0.6rem;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.15s ease;
        }

        .cu-btn-create-flag:hover {
            background: #fde68a;
        }

        .cu-empty-state {
            padding: 3.5rem 1.5rem;
            text-align: center;
            color: #64748b;
        }
    </style>

    @php
        $complianceRate = $totalStudents > 0 ? round(($withinLimitCount / $totalStudents) * 100) : 100;
    @endphp

    <div class="cu-wrap">
        @if (session()->has('message'))
            <div class="cu-flash">
                <svg style="width:18px;height:18px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('message') }}</span>
            </div>
        @endif

        <!-- Clean Top Header -->
        <div class="cu-header-card">
            <div>
                <div class="cu-header-meta">
                    <span class="cu-session-pill">
                        <span class="cu-session-dot"></span>
                        {{ $selectedSessionLabel }}
                    </span>
                    <span class="cu-policy-pill">Max Limit: {{ $maxCreditUnits }} Units / Semester</span>
                </div>
                <h2 class="cu-title">Student Credit Units</h2>
                <p class="cu-subtitle">
                    Monitor total registered credit units per student and flag registrations that exceed the maximum unit limit.
                </p>
            </div>

            <div class="cu-header-actions">
                @if ($flaggedCount > 0)
                    <span class="cu-alert-chip">
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        {{ $flaggedCount }} Overloaded {{ $flaggedCount === 1 ? 'Student' : 'Students' }}
                    </span>
                    <button type="button" wire:click="flagOverloadedStudents" class="cu-sync-btn">
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Sync Overloaded Flags
                    </button>
                @else
                    <span class="cu-ok-chip">
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        All Students Within Limit
                    </span>
                @endif
            </div>
        </div>

        <!-- 4 KPI Stat Cards -->
        <div class="cu-kpi-grid">
            <div class="cu-kpi-card">
                <div>
                    <p class="cu-kpi-label">Total Students</p>
                    <p class="cu-kpi-value">{{ $totalStudents }}</p>
                    <p class="cu-kpi-sub">Registered directory</p>
                </div>
                <div class="cu-kpi-icon" style="background:#eff6ff;color:#2563eb;border:1px solid #dbeafe;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>

            <div class="cu-kpi-card">
                <div>
                    <p class="cu-kpi-label">Maximum Allowed</p>
                    <p class="cu-kpi-value">{{ $maxCreditUnits }}</p>
                    <p class="cu-kpi-sub">Credit units / semester</p>
                </div>
                <div class="cu-kpi-icon" style="background:#eef2ff;color:#4f46e5;border:1px solid #e0e7ff;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>

            <button type="button" wire:click="$set('statusFilter', 'normal')"
                class="cu-kpi-card clickable {{ $statusFilter === 'normal' ? 'active-emerald' : '' }}">
                <div>
                    <p class="cu-kpi-label" style="color:#059669;">Within Limit</p>
                    <p class="cu-kpi-value" style="color:#047857;">{{ $withinLimitCount }}</p>
                    <p class="cu-kpi-sub" style="color:#10b981;">{{ $complianceRate }}% compliant</p>
                </div>
                <div class="cu-kpi-icon" style="background:#ecfdf5;color:#059669;border:1px solid #d1fae5;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </button>

            <button type="button" wire:click="$set('statusFilter', 'flagged')"
                class="cu-kpi-card clickable {{ $flaggedCount > 0 ? 'flagged-tint' : '' }} {{ $statusFilter === 'flagged' ? 'active-red' : '' }}">
                <div>
                    <p class="cu-kpi-label" style="color:#dc2626;">Exceeded Limit</p>
                    <p class="cu-kpi-value" style="color:#dc2626;">{{ $flaggedCount }}</p>
                    <p class="cu-kpi-sub" style="color:#ef4444;">
                        {{ $flaggedCount > 0 ? 'Flagged for review' : 'No violations' }}
                    </p>
                </div>
                <div class="cu-kpi-icon" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </button>
        </div>

        <!-- Main Table Panel -->
        <div class="cu-panel">
            <!-- Toolbar -->
            <div class="cu-toolbar">
                <div class="cu-tabs">
                    <button type="button" wire:click="$set('statusFilter', 'all')"
                        class="cu-tab {{ $statusFilter === 'all' ? 'is-active' : '' }}">
                        All <span class="cu-tab-count">{{ $totalStudents }}</span>
                    </button>
                    <button type="button" wire:click="$set('statusFilter', 'flagged')"
                        class="cu-tab {{ $statusFilter === 'flagged' ? 'is-active-red' : '' }}">
                        Flagged <span class="cu-tab-count">{{ $flaggedCount }}</span>
                    </button>
                    <button type="button" wire:click="$set('statusFilter', 'normal')"
                        class="cu-tab {{ $statusFilter === 'normal' ? 'is-active-green' : '' }}">
                        Within Limit <span class="cu-tab-count">{{ $withinLimitCount }}</span>
                    </button>
                </div>

                <div class="cu-filters">
                    <div class="cu-search-box">
                        <svg class="cu-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Search student or matric..."
                            class="cu-input">
                    </div>

                    <select wire:model.live="selectedSessionId" class="cu-select">
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}">
                                {{ $session->name }} ({{ $session->semester == 1 ? '1st' : '2nd' }} Sem){{ $session->is_active ? ' • Active' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <select wire:model.live="levelFilter" class="cu-select">
                        <option value="">All Levels</option>
                        <option value="100">100 Level</option>
                        <option value="200">200 Level</option>
                        <option value="300">300 Level</option>
                        <option value="400">400 Level</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="cu-table-wrap">
                <table class="cu-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Level</th>
                            <th>Registered Courses</th>
                            <th>Total Credit Units</th>
                            <th>Status</th>
                            <th style="text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            @php
                                $percent = min(100, (int) round(($row->total_units / $maxCreditUnits) * 100));
                                $initials = strtoupper(substr($row->student->first_name ?? 'S', 0, 1) . substr($row->student->last_name ?? '', 0, 1));
                                $barColor = $row->exceeds_limit
                                    ? '#ef4444'
                                    : ($row->total_units >= 21 ? '#f59e0b' : '#10b981');
                            @endphp
                            <tr class="{{ $row->exceeds_limit ? 'cu-row-flagged' : '' }}">
                                <td>
                                    <div class="cu-student-cell">
                                        <div class="cu-avatar {{ $row->exceeds_limit ? 'is-flagged' : '' }}">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <div class="cu-student-name">
                                                {{ $row->student->first_name }} {{ $row->student->last_name }}
                                            </div>
                                            <div class="cu-matric">{{ $row->student->matric_no }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="cu-level-badge">{{ $row->student->level }}L</span>
                                </td>

                                <td>
                                    @if ($row->courses->isNotEmpty())
                                        <div class="cu-courses-list">
                                            @foreach ($row->courses as $course)
                                                <span title="{{ $course->title }} ({{ $course->unit_load }} credit units)" class="cu-course-chip">
                                                    <span>{{ $course->code }}</span>
                                                    <span class="cu-course-unit">{{ $course->unit_load }}u</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span style="font-size:0.75rem;color:#94a3b8;font-style:italic;">No courses registered</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="cu-load-wrap">
                                        <div class="cu-load-top">
                                            <div>
                                                <span class="cu-load-num {{ $row->exceeds_limit ? 'is-flagged' : '' }}">{{ $row->total_units }}</span>
                                                <span class="cu-load-max">/ {{ $maxCreditUnits }} units</span>
                                            </div>
                                            <span class="cu-load-courses">{{ $row->course_count }} {{ $row->course_count === 1 ? 'course' : 'courses' }}</span>
                                        </div>
                                        <div class="cu-progress-track">
                                            <div class="cu-progress-fill" style="width: {{ $percent }}%; background: {{ $barColor }};"></div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($row->exceeds_limit)
                                        <span class="cu-status-flagged">
                                            <span style="width:7px;height:7px;border-radius:9999px;background:#dc2626;"></span>
                                            Flagged (+{{ $row->excess_units }}u over)
                                        </span>
                                    @elseif ($row->total_units === 0)
                                        <span class="cu-status-empty">Not Registered</span>
                                    @else
                                        <span class="cu-status-ok">
                                            <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Within Limit
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align:right;">
                                    @if ($row->flag_record)
                                        <a href="{{ route('admin.abnormalities.show', $row->flag_record->id) }}" class="cu-btn-review" wire:navigate>
                                            Review Flag &rarr;
                                        </a>
                                    @elseif ($row->exceeds_limit)
                                        <button type="button" wire:click="flagOverloadedStudents" class="cu-btn-create-flag">
                                            Create Flag
                                        </button>
                                    @else
                                        <span style="font-size:0.75rem;color:#cbd5e1;">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="cu-empty-state">
                                    <p style="font-weight:600;color:#334155;margin:0;">No students found</p>
                                    <p style="font-size:0.8rem;color:#94a3b8;margin:0.25rem 0 0 0;">Try adjusting your search or filter selections.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
