@extends('layouts.adminMain')

@section("content")
<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
        max-width: 700px;
        margin-top: 20px;
        margin-bottom: 40px;
    }
    .card {
        border: 1px solid #e0e6ed;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
        background-color: #ffffff;
    }
    h2 {
        font-weight: 600;
        color: #344767;
        margin-bottom: 20px;
        text-align: center;
        font-size: 1.75rem;
    }
    .form-label {
        font-weight: 500;
        color: #67748e;
        font-size: 0.9rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.9rem;
        border: 1px solid #e0e6ed;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
    }
    .form-control::placeholder {
        color: #aeb8c3;
        opacity: 1;
    }
    .btn-primary {
        background-color: #5e72e4;
        border-color: #5e72e4;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease;
        width: 100%;
    }
    .btn-primary:hover {
        background-color: #324bb8;
        border-color: #324bb8;
        transform: translateY(-2px);
    }
    .alert-success {
        border-radius: 8px;
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
        padding: 15px;
        margin-bottom: 20px;
    }
    textarea.form-control {
        min-height: 100px;
    }

    /* Styles for the HTML5 Details/Summary Dropdown */
    .skills-details-dropdown {
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        background: white;
    }
    
    .skills-details-dropdown summary {
        padding: 8px 12px;
        cursor: pointer;
        list-style: none;
        border-radius: 8px;
        background: white;
        position: relative;
    }
    
    .skills-details-dropdown summary::-webkit-details-marker {
        display: none;
    }
    
    .skills-details-dropdown summary::after {
        content: "▼";
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.8rem;
        color: #67748e;
        transition: transform 0.3s ease;
    }
    
    .skills-details-dropdown[open] summary::after {
        transform: translateY(-50%) rotate(180deg);
    }
    
    .skills-details-dropdown .skills-content {
        padding: 10px;
        border-top: 1px solid #e0e6ed;
        max-height: 200px;
        overflow-y: auto;
    }

    .skills-details-dropdown .skill-item {
        display: block;
        padding: 5px 0;
    }
    
    .skills-details-dropdown .skill-item label {
        cursor: pointer;
        font-size: 0.9rem;
        color: #67748e;
        margin-bottom: 0;
        display: flex;
        align-items: center;
    }
    
    .skills-details-dropdown .skill-item input[type="checkbox"] {
        margin-right: 8px;
        accent-color: #5e72e4;
    }

    .skills-details-dropdown .summary-text-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding-right: 25px; /* Space for the arrow */
    }
</style>

<div class="container">
    <div class="card">
        <h2 class="text-center">Edit Internship</h2>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('internship.update', $internship->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Internship Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $internship->title) }}" placeholder="e.g., Software Engineering Intern" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $internship->company_name) }}" placeholder="e.g., Google" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Company Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $internship->email) }}" placeholder="e.g., hr@google.com" required>
            </div>
            
            <div class="mb-3">
                <label for="short_description" class="form-label">Short Description</label>
                <input type="text" class="form-control" id="short_description" name="short_description" value="{{ old('short_description', $internship->short_description) }}" placeholder="A short overview of the role" required>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="deadline" class="form-label">Application Deadline</label>
                        <input type="date" class="form-control" id="deadline" name="deadline" value="{{ old('deadline', $internship->deadline) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $internship->location) }}" placeholder="e.g., New York, NY" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="work_type" class="form-label">Work Type</label>
                        <select class="form-select" id="work_type" name="work_type" required>
                            <option value="Remote" {{ old('work_type', $internship->work_type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                            <option value="Onsite" {{ old('work_type', $internship->work_type) == 'Onsite' ? 'selected' : '' }}>Onsite</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="job_type" class="form-label">Job Type</label>
                        <select class="form-select" id="job_type" name="job_type" required>
                            <option value="Full Time" {{ old('job_type', $internship->job_type) == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                            <option value="Part Time" {{ old('job_type', $internship->job_type) == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration', $internship->duration) }}" placeholder="e.g., 3-6 months" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="salary" class="form-label">Salary</label>
                <input type="text" class="form-control" id="salary" name="salary" value="{{ old('salary', $internship->salary) }}" placeholder="e.g., $20/hr (optional)">
            </div>

            <div class="mb-3">
                <label for="job_description" class="form-label">Job Description</label>
                <textarea class="form-control" id="job_description" name="job_description" rows="4" placeholder="Provide a detailed description of the role and what the intern will do." required>{{ old('job_description', $internship->job_description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="responsibilities" class="form-label">Responsibilities</label>
                <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4" placeholder="List the key responsibilities of the intern." required>{{ old('responsibilities', $internship->responsibilities) }}</textarea>
            </div>
            
            {{-- Corrected Skills Dropdown using HTML5 details tag --}}
            <div class="mb-3">
                <label class="form-label">Skills Required</label>
                <details class="skills-details-dropdown" id="skillsDropdown">
                    <summary>
                        <div class="summary-text-container">
                            <span id="dropdownText">Select Skills</span>
                            <span id="selectedCount"></span>
                        </div>
                    </summary>
                    <div class="skills-content">
                        @foreach($skills as $skill) 
                            <div class="skill-item">
                                <label>
                                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" 
                                        {{ in_array($skill->id, $internship->skills->pluck('id')->toArray()) ? 'checked' : '' }}>
                                    {{ $skill->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </details>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Internship</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing skills dropdown...');
    
    const dropdown = document.getElementById('skillsDropdown');
    const checkboxes = dropdown.querySelectorAll('input[type="checkbox"]');
    const dropdownText = document.getElementById('dropdownText');
    const selectedCount = document.getElementById('selectedCount');

    // Function to update the display text based on selected checkboxes
    function updateDropdownText() {
        const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
        
        if (checkedBoxes.length === 0) {
            dropdownText.textContent = 'Select Skills';
            selectedCount.textContent = '';
        } else if (checkedBoxes.length === 1) {
            const skillName = checkedBoxes[0].parentElement.textContent.trim();
            dropdownText.textContent = skillName;
            selectedCount.textContent = '';
        } else {
            dropdownText.textContent = 'Multiple skills selected';
            selectedCount.textContent = `(${checkedBoxes.length})`;
        }
    }
    
    // Listen for changes on all checkboxes to update the display text
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', updateDropdownText);
    });
    
    // Initialize the text on page load
    updateDropdownText();
    
    console.log('Skills dropdown initialized successfully');
});
</script>
@endsection
