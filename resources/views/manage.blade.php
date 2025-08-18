@extends('layouts.userMain') {{-- Assuming you have a main app layout --}}

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Manage Your Skills</h2>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('skills.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="skills" class="block text-gray-700 text-sm font-semibold mb-2">
                    Skills (e.g., PHP, JavaScript, Laravel, Vue.js)
                </label>
                <textarea 
                    name="skills" 
                    id="skills" 
                    rows="4" 
                    class="form-textarea mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                    placeholder="Enter your skills, separated by commas or new lines.">{{ old('skills', $userSkills) }}</textarea>
            </div>
            
            <div class="flex items-center justify-end">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Save Skills
                </button>
            </div>
        </form>
    </div>
</div>
@endsection