<div>
    <x-slot name="header">
        Welcome to your Dashboard
    </x-slot>

    <div class="py-4">
        <!-- Welcome Card -->
        <div class="glass-card p-6 md:p-8 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2 brand-font">Hello, {{ auth()->user()->name }}! 👋
                    </h3>
                    <p class="text-slate-500 mb-0">Welcome to the KASU Result Tracking System. From here you can manage
                        your academic profile.</p>
                </div>
                <div class="flex-shrink-0">
                    <span class="badge-abu">{{ auth()->user()->roles->first()->name ?? 'Student' }} Account</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @hasanyrole('admin|exam_officer')
                <div class="glass-card p-6 border-l-4" style="border-left-color: var(--abu-green);">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Users</p>
                    <h4 class="text-3xl font-bold text-slate-800 brand-font">{{ $totalUsers }}</h4>
                </div>
                <div class="glass-card p-6 border-l-4" style="border-left-color: var(--abu-emerald);">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Courses</p>
                    <h4 class="text-3xl font-bold text-slate-800 brand-font">{{ $totalCourses }}</h4>
                </div>
                
                @if($unresolvedFlags > 0)
                <div class="glass-card p-6 border-l-4 bg-red-50/50" style="border-left-color: #ef4444;">
                    <p class="text-sm font-semibold text-red-500 uppercase tracking-wider mb-1">Unresolved Flags</p>
                    <h4 class="text-3xl font-bold text-red-600 brand-font">{{ $unresolvedFlags }}</h4>
                </div>
                @else
                <div class="glass-card p-6 border-l-4" style="border-left-color: var(--abu-slate);">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Active Session</p>
                    <h4 class="text-3xl font-bold text-slate-800 brand-font text-xl">{{ $activeSessionName }}</h4>
                </div>
                @endif
            @endhasanyrole
            
            @role('student')
                <div class="glass-card p-6 border-l-4" style="border-left-color: var(--abu-green);">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Current CGPA</p>
                    <h4 class="text-3xl font-bold text-slate-800 brand-font">{{ number_format($cgpa, 2) }}</h4>
                </div>
                <div class="glass-card p-6 border-l-4 {{ $exceedsMaxUnits ? 'bg-red-50/60' : '' }}" style="border-left-color: {{ $exceedsMaxUnits ? '#ef4444' : 'var(--abu-emerald)' }};">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-sm font-semibold {{ $exceedsMaxUnits ? 'text-red-600' : 'text-slate-500' }} uppercase tracking-wider">Registered Credit Units</p>
                        @if($exceedsMaxUnits)
                            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-700">FLAGGED</span>
                        @endif
                    </div>
                    <h4 class="text-3xl font-bold {{ $exceedsMaxUnits ? 'text-red-700' : 'text-slate-800' }} brand-font">
                        {{ $activeSessionUnits }} <span class="text-base font-normal text-slate-500">/ {{ $maxCreditUnits }} max</span>
                    </h4>
                    @if($exceedsMaxUnits)
                        <p class="text-xs text-red-600 font-medium mt-1">Exceeds maximum allowed units by {{ $activeSessionUnits - $maxCreditUnits }}</p>
                    @else
                        <p class="text-xs text-slate-500 mt-1">Total Units Earned: {{ $totalUnits }}</p>
                    @endif
                </div>
                <div class="glass-card p-6 border-l-4" style="border-left-color: var(--abu-slate);">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Active Session</p>
                    <h4 class="text-3xl font-bold text-slate-800 brand-font text-xl">{{ $activeSessionName }}</h4>
                </div>
            @endrole
        </div>
    </div>

    @role('student')
        <!-- Quick Actions for Students -->
        <div class="mt-8">
            <h4 class="text-xl font-bold text-slate-800 mb-4 brand-font">Quick Actions</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('student.course-registration') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">Course Registration
                        </h5>
                        <p class="text-slate-500 text-sm mb-0">Select and register for your courses for the active academic
                            session.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
                <a href="{{ route('student.results') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">My Results</h5>
                        <p class="text-slate-500 text-sm mb-0">View your uploaded results and academic standing.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    @endrole

    @role('exam_officer')
        <!-- Quick Actions for Exam Officer -->
        <div class="mt-8">
            <h4 class="text-xl font-bold text-slate-800 mb-4 brand-font">Quick Actions</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.abnormalities') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">Result Abnormalities
                            Queue</h5>
                        <p class="text-slate-500 text-sm mb-0">Review and resolve flagged results and score anomalies.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
                <a href="{{ route('admin.credit-units') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">Student Credit Units</h5>
                        <p class="text-slate-500 text-sm mb-0">Track total credit units per student and flag overloaded registrations.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
                <a href="{{ route('admin.results') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">All Results</h5>
                        <p class="text-slate-500 text-sm mb-0">View all uploaded results across departments.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    @endrole
    @role('lecturer')
        @if($unreadMessages > 0)
            <div style="margin-top:1.5rem;padding:1rem 1.25rem;border-radius:1rem;background:#fef2f2;border:1px solid #fecaca;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <span style="width:10px;height:10px;border-radius:9999px;background:#dc2626;flex-shrink:0;"></span>
                    <div style="font-size:0.875rem;color:#991b1b;">
                        <strong>Action Required:</strong> You have <strong>{{ $unreadMessages }}</strong> unread resolution {{ $unreadMessages === 1 ? 'message' : 'messages' }} from the Exam Officer / Admin.
                    </div>
                </div>
                <a href="{{ route('lecturer.messages') }}" wire:navigate
                    style="padding:0.45rem 0.9rem;border-radius:0.6rem;background:#dc2626;color:#fff;font-size:0.8rem;font-weight:700;text-decoration:none;">
                    View Messages &rarr;
                </a>
            </div>
        @endif

        <!-- Quick Actions for Lecturer -->
        <div class="mt-8">
            <h4 class="text-xl font-bold text-slate-800 mb-4 brand-font">Lecturer Actions</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('lecturer.result-upload') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-1">Result Upload</h5>
                        <p class="text-slate-500 text-sm mb-0">Select your courses and enter CA and Exam scores for students.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
                <a href="{{ route('lecturer.messages') }}"
                    class="glass-card p-6 flex items-center justify-between hover:bg-slate-50 transition-colors group cursor-pointer"
                    style="text-decoration: none;">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h5 class="font-bold text-lg text-slate-800 group-hover:text-[#2563EB] mb-0">Resolution Messages</h5>
                            @if($unreadMessages > 0)
                                <span style="background:#dc2626;color:#fff;font-size:0.7rem;font-weight:700;padding:2px 8px;border-radius:9999px;">
                                    {{ $unreadMessages }} new
                                </span>
                            @endif
                        </div>
                        <p class="text-slate-500 text-sm mb-0">Read flagged result instructions sent by Admins or Exam Officers.</p>
                    </div>
                    <div class="text-gray-400 group-hover:text-[#2563EB]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    @endrole
</div>
</div>
