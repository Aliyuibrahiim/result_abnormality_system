<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @if (session()->has('message'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('message') }}
                    </div>
                @endif
                @if (session()->has('warning'))
                    <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded relative">
                        <strong>Flagged:</strong> {{ session('warning') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h3 class="text-xl font-bold">Course Registration</h3>
                        @if ($activeSession)
                            <p class="text-sm text-gray-600">
                                Registering for <strong>{{ $activeSession->name }}</strong> -
                                {{ $activeSession->semester == 1 ? 'First Semester' : 'Second Semester' }}
                            </p>
                        @else
                            <p class="text-sm text-red-600 font-medium">No active academic session. Please contact the administrator.</p>
                        @endif
                    </div>

                    @if ($activeSession)
                        <!-- Live Credit Units Counter -->
                        <div class="flex items-center gap-4 px-5 py-3 rounded-xl border {{ $exceedsMaxUnits ? 'bg-red-50 border-red-300' : 'bg-emerald-50 border-emerald-200' }}">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider {{ $exceedsMaxUnits ? 'text-red-600' : 'text-emerald-700' }}">
                                    Total Credit Units
                                </div>
                                <div class="text-2xl font-bold {{ $exceedsMaxUnits ? 'text-red-700' : 'text-emerald-900' }}">
                                    {{ $totalSelectedUnits }} <span class="text-sm font-medium text-gray-500">/ {{ $maxCreditUnits }} Max</span>
                                </div>
                            </div>
                            @if ($exceedsMaxUnits)
                                <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-red-600 text-white shadow-sm">
                                    FLAGGED: +{{ $totalSelectedUnits - $maxCreditUnits }} Over Limit
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-emerald-600 text-white shadow-sm">
                                    Within Limit
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                @if ($activeSession && $exceedsMaxUnits)
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-lg flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <h4 class="font-bold text-red-900">Maximum Credit Units Exceeded!</h4>
                            <p class="text-sm text-red-700 mt-0.5">
                                You have selected <strong>{{ $totalSelectedUnits }} credit units</strong>, which exceeds the maximum allowed <strong>{{ $maxCreditUnits }} units</strong> by <strong>{{ $totalSelectedUnits - $maxCreditUnits }} unit(s)</strong>. Saving this registration will flag your account for academic review.
                            </p>
                        </div>
                    </div>
                @endif

                @if ($activeSession)
                    <form wire:submit.prevent="registerCourses">
                        <div class="overflow-x-auto border rounded-lg border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Select</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Title</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credit Units</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($courses as $course)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" wire:model.live="selectedCourses" value="{{ $course->id }}" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $course->code }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $course->title }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $course->level }}L</td>
                                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-700">{{ $course->unit_load }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No courses available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="4" class="px-6 py-3 text-right text-sm font-bold text-gray-700">Selected Total Credit Units:</td>
                                        <td class="px-6 py-3 text-sm font-bold {{ $exceedsMaxUnits ? 'text-red-600' : 'text-emerald-700' }}">
                                            {{ $totalSelectedUnits }} / {{ $maxCreditUnits }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="{{ $exceedsMaxUnits ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white font-bold py-2 px-6 rounded-lg shadow transition duration-150 ease-in-out">
                                {{ $exceedsMaxUnits ? 'Save Registration (Flagged: Over Limit)' : 'Save Registration' }}
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
