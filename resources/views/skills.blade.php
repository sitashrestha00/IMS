@extends('layouts.userMain')

@section('content')
<div class="container mx-auto px-4 py-8 mt-16">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h4 class="text-2xl font-extrabold text-gray-800 mb-2 text-center">My Skills</h4>
        <p class="text-center text-gray-500 mb-8">
            Select the skills that best describe your expertise.
        </p>

        @if(session('success'))
            <div class="flex items-center bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-lg" role="alert">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <form action="{{ route('user.skills.update') }}" method="POST">
            @csrf
            
            <div class="flex justify-end mb-4">
                <select id="categoryFilter" class="form-select block w-full sm:w-auto mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <option value="all">All Categories</option>
                    @foreach($allSkills->pluck('skill_category')->unique()->filter() as $category)
                        @if(!empty(trim($category)))
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    S.N
                                </th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Skill
                                </th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Category
                                </th>
                                <th scope="col" class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($allSkills as $index => $skill)
                                <tr data-category="{{ $skill->skill_category }}">
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $skill->name }}
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                        {{ $skill->skill_category }}
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 text-right">
                                        <div class="flex items-center justify-end">
                                            <input
                                                type="checkbox"
                                                name="skills[]"
                                                id="skill-{{ $skill->id }}"
                                                value="{{ $skill->id }}"
                                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                                {{ in_array($skill->id, $userSkills) ? 'checked' : '' }}>
                                            <label for="skill-{{ $skill->id }}" class="sr-only">Select {{ $skill->name }}</label>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-center text-sm text-gray-500">
                                        No skills available to select at the moment. Please check back later.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="flex items-center justify-end mt-8">
                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-black text-white font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-offset-2 transition-colors duration-200">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryFilter = document.getElementById('categoryFilter');
    const tableBody = document.querySelector('tbody');
    const tableRows = tableBody.querySelectorAll('tr');

    categoryFilter.addEventListener('change', function() {
        const selectedCategory = this.value;

        tableRows.forEach(row => {
            const rowCategory = row.getAttribute('data-category');
            
            if (selectedCategory === 'all' || rowCategory === selectedCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endsection