@extends('layouts.userMain')

@section("content")

@php
    // Define a palette of soft background colors, matching your TailwindCSS theme
    $colors = ['#fffbeb', '#ecfdf5', '#f5f3ff', '#f0f9ff', '#fff1f2', '#f0fdfa'];
@endphp

<div class="bg-white min-h-screen pt-20">
    <div class="container mx-auto px-4 md:px-8">
        {{-- Tabs Section --}}
        <div class="flex border-b border-white mb-0  justify-center">
    <a href="{{ route('internships.recommended') }}" class="py-2 px-4 text-sm font-medium{{ request()->routeIs('internships.recommended') ? 'text-black' :  'hover:text-gray-700' }}">
        For You
    </a>
    <a href="{{ route('internships.skill_based_matches') }}" class="py-2 px-4 text-sm font-medium  {{ request()->routeIs('internships.skill_based_matches') ? : 'text-black hover:text-gray-700' }}">
        For Your Skills
    </a>
</div> 
        <div class="flex justify-between items-center mb-2">
            <h4 class="text-xl font-bold text-gray-900">
                Recommended Internships
                <span class="text-gray-500 font-normal">({{ $internships->total() }})</span>
            </h4>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Sort by:</span>
                <select name="sort_by" id="sort-by" class="border rounded-lg p-1 text-sm bg-gray-100">
                    <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort_by') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Sidebar --}}
            <aside class="lg:col-span-3">
                <form id="filter-form" action="{{ request()->routeIs('internships.skill_based_matches') ? route('internships.skill_based_matches') : route('internships.recommended') }}" method="GET" class="bg-white p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold text-lg mb-4 text-gray-900">Filters</h3>
                    
                    {{-- Working schedule Filter --}}
                    <div class="mb-6">
                        <h4 class="font-semibold text-base mb-3 text-gray-700">Working schedule</h4>
                        <div class="space-y-2">
                            @foreach(['Full time', 'Part time', 'Internship', 'Project work', 'Volunteering'] as $jobType)
                                <label class="flex items-center text-sm text-gray-600">
                                    <input type="checkbox" name="job_types[]" value="{{ $jobType }}" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 filter-input" {{ (is_array(request('job_types')) && in_array($jobType, request('job_types'))) ? 'checked' : '' }}>
                                    <span class="ml-3">{{ $jobType }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    {{-- Employment Type Filter --}}
                    <div class="mb-6">
                        <h4 class="font-semibold text-base mb-3 text-gray-700">Employment Type</h4>
                        <div class="space-y-2">
                            @foreach(['Full day', 'Flexible schedule', 'Shift work', 'Distant work', 'Shift method'] as $workType)
                                <label class="flex items-center text-sm text-gray-600">
                                    <input type="checkbox" name="work_types[]" value="{{ $workType }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500 filter-input" {{ (is_array(request('work_types')) && in_array($workType, request('work_types'))) ? 'checked' : '' }}>
                                    <span class="ml-3">{{ $workType }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </aside>

            {{-- Main Content --}}
            <main class="lg:col-span-9">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($internships as $index => $internship)
                        @php
                            $isExpired = \Carbon\Carbon::parse($internship->deadline)->isPast();
                            $color = $colors[$index % count($colors)];
                        @endphp

                        <div class="relative rounded-2xl shadow-sm transition-all duration-200 p-6 flex flex-col hover:shadow-lg" style="background-color: {{ $color }};">
                            
                            {{-- Top Section: Date and Save/Share Buttons --}}
                            <div class="flex items-start justify-between mb-4">
                                <p class="text-xs text-gray-500">Apply By: {{ \Carbon\Carbon::parse($internship->deadline)->format('d M, Y') }}</p>
                                <div class="flex items-center gap-2">
                                    @auth
                                        @php
                                            $isSaved = in_array($internship->id, $savedInternshipIds);
                                        @endphp
                                        <button class="save-btn h-8 w-8 flex items-center justify-center rounded-full bg-white shadow-md hover:bg-gray-100 transition-colors {{ $isSaved ? 'text-indigo-600' : 'text-gray-400' }}" title="Save" data-id="{{ $internship->id }}">
                                            <i class="{{ $isSaved ? 'fas' : 'far' }} fa-bookmark text-xs"></i>
                                        </button>
                                    @endauth
                                    <button 
                                        class="share-btn h-8 w-8 flex items-center justify-center rounded-full bg-white shadow-md hover:bg-gray-100 transition-colors text-gray-400" 
                                        title="Share" 
                                        data-url="{{ route('internship.more', $internship->id) }}">
                                        <i class="fas fa-share-alt text-xs"></i>
                                    </button>
                                </div>
                            </div>
                            
                            {{-- Middle Section: Job Info and Tags --}}
                            <div class="flex-grow">
                                <h3 class="font-bold text-lg text-gray-900">{{ $internship->title }}</h3>
                                <p class="text-sm text-gray-600 mb-4">{{ $internship->company_name ?? 'A Great Company' }}</p>
                                
                                <div class="flex flex-wrap gap-2 text-xs mb-4">
                                    <span class="bg-gray-200 text-gray-700 font-medium px-3 py-1 rounded-full">{{ $internship->work_type }}</span>
                                    <span class="bg-gray-200 text-gray-700 font-medium px-3 py-1 rounded-full">{{ $internship->job_type }}</span>
                                </div>
                            </div>

                            {{-- Red banner for expired cards --}}
                            @if($isExpired)
                            <div class="flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 font-medium rounded-full text-xs">
                               <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                               <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                               </svg>
                             <span>No longer accepting Applicants</span>
                            </div>
                            @endif
                            
                            {{-- Bottom Section: Salary and Details Button --}}
                           <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-200">
                                <p class="text-sm font-semibold text-gray-700">Salary: Rs.{{ $internship->salary }}</p>
                                <a href="{{ route('internship.more', $internship->id) }}?color={{ ltrim($color, '#') }}" class="inline-block text-center bg-gray-900 text-white font-semibold px-3 py-1 rounded-xl text-xs hover:bg-gray-800 transition-colors">
                                    Details
                                </a>
                           </div>

                            {{-- Company Logo at the top right --}}
                            {{-- <div class="absolute top-4 right-4 h-10 w-10 bg-white rounded-full shadow-md flex items-center justify-center text-gray-700 font-bold text-sm">
                                {{ substr($internship->company_name ?? 'C', 0, 1) }}
                            </div> --}}
                        </div>
                    @empty
                        <div class="lg:col-span-3 bg-white rounded-lg shadow-sm p-8 text-center">
                            <h3 class="text-xl font-bold text-gray-700">No Internships Found</h3>
                            <p class="text-gray-500 mt-2">Try adjusting your search or filter criteria.</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-8 mb-2">
                    @if ($internships instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        {{ $internships->withQueryString()->links() }}
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
{{-- Original scripts push, kept intact --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filter-form');
    const sortBySelect = document.getElementById('sort-by');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;
    
    document.body.addEventListener('click', function(event) {
        const saveButton = event.target.closest('.save-btn');
        if (saveButton) {
            handleSaveClick(saveButton);
        }

        const shareButton = event.target.closest('.share-btn');
        if (shareButton) {
            handleShareClick(shareButton);
        }
    });

    async function handleSaveClick(button) {
        const internshipId = button.dataset.id;
        const url = `/internships/${internshipId}/save`;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                if (response.status === 401 || response.status === 419) {
                    window.location.href = '/login';
                    return;
                }
                throw new Error('Network response was not ok.');
            }

            const data = await response.json();
            const icon = button.querySelector('i');

            if (data.is_saved) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.classList.add('text-indigo-600');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                button.classList.remove('text-indigo-600');
            }
        } catch (error) {
            console.error('There was a problem with the save operation:', error);
        }
    }

    async function handleShareClick(button) {
        const urlToShare = button.dataset.url;
        const title = "Check out this internship!";

        try {
            if (navigator.share) {
                await navigator.share({
                    title: title,
                    url: urlToShare,
                });
            } else {
                await navigator.clipboard.writeText(urlToShare);
                alert('Link copied to clipboard!');
            }
        } catch (error) {
            console.error('Error sharing:', error);
            alert('Could not share or copy link. Please copy it manually.');
        }
    }

    const filterInputs = filterForm.querySelectorAll('.filter-input');
    filterInputs.forEach(input => {
        input.addEventListener('change', () => {
            submitFormWithDebounce();
        });
    });
    
    if (sortBySelect) {
        sortBySelect.addEventListener('change', function () {
            const url = new URL(filterForm.action);
            const formData = new FormData(filterForm);

            for (let [key, value] of formData.entries()) {
                if (key !== 'sort_by') {
                    url.searchParams.append(key, value);
                }
            }
            
            url.searchParams.set('sort_by', this.value);
            window.location.href = url.toString();
        });
    }

    let debounceTimer;
    function submitFormWithDebounce() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            filterForm.submit();
        }, 500);
    }
});
</script>
@endpush

@endsection
