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
        border: 1px solid #101010;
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

    /* SOLUTION 1: Styled Multiple Select */
    .skills-select-multiple {
        min-height: 120px;
        border-radius: 8px;
        border: 1px solid #e0e6ed;
        padding: 8px;
    }

    /* SOLUTION 2: Checkbox Grid */
    .skills-checkbox-grid {
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        padding: 15px;
        max-height: 200px;
        overflow-y: auto;
        background: white;
    }
    
    .skills-checkbox-grid .skill-item {
        display: inline-block;
        margin: 5px 10px 5px 0;
        white-space: nowrap;
    }
    
    .skills-checkbox-grid .skill-item label {
        cursor: pointer;
        font-size: 0.9rem;
        color: #67748e;
        margin-bottom: 0;
    }
    
    .skills-checkbox-grid .skill-item input[type="checkbox"] {
        margin-right: 8px;
    }

    /* SOLUTION 3: Simple Dropdown with Details/Summary */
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

    /* SOLUTION 4: Bootstrap Modal Trigger */
    .skills-modal-trigger {
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        padding: 8px 12px;
        cursor: pointer;
        background: white;
        position: relative;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .skills-modal-trigger::after {
        content: "▼";
        color: #67748e;
        font-size: 0.8rem;
    }

    /* Selected skills display */
    .selected-skills-display {
        font-size: 0.85rem;
        color: #67748e;
    }
</style>

<div class="container">
    <div class="card">
        <h3 class="text-center">Create Internship - Multiple Solutions</h3>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('internships.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Internship Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="e.g., Software Engineering Intern" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" placeholder="e.g., Google" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Company Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="e.g., hr@google.com" required>
            </div>
            
            <div class="mb-3">
                <label for="short_description" class="form-label">Short Description</label>
                <input type="text" class="form-control" id="short_description" name="short_description" placeholder="A short overview of the role" required>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="deadline" class="form-label">Application Deadline</label>
                        <input type="date" class="form-control" id="deadline" name="deadline" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" placeholder="e.g., New York, NY" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="work_type" class="form-label">Work Type</label>
                        <select class="form-select" id="work_type" name="work_type" required>
                            <option value="Remote">Remote</option>
                            <option value="Onsite">Onsite</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="job_type" class="form-label">Job Type</label>
                        <select class="form-select" id="job_type" name="job_type" required>
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" class="form-control" id="duration" name="duration" placeholder="e.g., 3-6 months" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="salary" class="form-label">Salary</label>
                <input type="text" class="form-control" id="salary" name="salary" placeholder="e.g: 10k/month">
            </div>

            <div class="mb-3">
                <label for="job_description" class="form-label">Job Description</label>
                <textarea class="form-control" id="job_description" name="job_description" rows="4" placeholder="Provide a detailed description of the role and what the intern will do." required></textarea>
            </div>

            <div class="mb-3">
                <label for="responsibilities" class="form-label">Responsibilities</label>
                <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4" placeholder="List the key responsibilities of the intern." required></textarea>
            </div>
            
            {{-- SOLUTION 1: Native Multiple Select (Most Reliable)
            <div class="mb-3">
                <label class="form-label">Skills Required - Solution 1 (Native Multiple Select)</label>
                <select class="form-control skills-select-multiple" name="skills[]" multiple>
                    @foreach($skills as $skill)
                        <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl/Cmd to select multiple skills</small>
            </div> --}}

            {{-- SOLUTION 2: Checkbox Grid (Always Works) --}}
            {{-- <div class="mb-3">
                <label class="form-label">Skills Required - Solution 2 (Checkbox Grid)</label>
                <div class="skills-checkbox-grid">
                    @foreach($skills as $skill)
                        <div class="skill-item">
                            <label>
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}">
                                {{ $skill->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div> --}}

            {{-- SOLUTION 3: HTML5 Details/Summary (No JavaScript) --}}
             <div class="mb-3">
                <label class="form-label">Skills Required - Solution 3 (HTML5 Details)</label>
                <details class="skills-details-dropdown">
                    <summary>
                        <span class="selection-text">Select Skills</span>
                        <span class="selected-count"></span>
                    </summary>
                    <div class="skills-content">
                        @foreach($skills as $skill) 
                            <div class="skill-item">
                                <label>
                                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" onchange="updateDetailsDisplay()">
                                    {{ $skill->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </details>
            </div>

            {{-- SOLUTION 4: Modal Trigger (Bootstrap Modal) --}}
            {{-- <div class="mb-3">
                <label class="form-label">Skills Required - Solution 4 (Modal)</label>
                <div class="skills-modal-trigger" data-bs-toggle="modal" data-bs-target="#skillsModal">
                    <span id="modal-selected-text">Select Skills</span>
                </div>
            </div> --}}

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

{{-- Modal for Solution 4 --}}
{{-- <div class="modal fade" id="skillsModal" tabindex="-1" aria-labelledby="skillsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="skillsModalLabel">Select Skills</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="skills-checkbox-grid">
                    @foreach($skills as $skill)
                        <div class="skill-item">
                            <label>
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" onchange="updateModalDisplay()">
                                {{ $skill->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> --}}
@endsection

@section('scripts')
<script>
    // Solution 3: Update Details/Summary display
    // function updateDetailsDisplay() {
    //     const checkboxes = document.querySelectorAll('.skills-details-dropdown input[type="checkbox"]');
    //     const selected = Array.from(checkboxes).filter(cb => cb.checked);
    //     const selectionText = document.querySelector('.skills-details-dropdown .selection-text');
    //     const selectedCount = document.querySelector('.skills-details-dropdown .selected-count');
        
    //     if (selected.length === 0) {
    //         selectionText.textContent = 'Select Skills';
    //         selectedCount.textContent = '';
    //     } else if (selected.length === 1) {
    //         selectionText.textContent = selected[0].parentElement.textContent.trim();
    //         selectedCount.textContent = '';
    //     } else {
    //         selectionText.textContent = 'Multiple skills selected';
    //         selectedCount.textContent = `(${selected.length})`;
    //     }
    // }

    // Solution 4: Update Modal display
    // function updateModalDisplay() {
    //     const checkboxes = document.querySelectorAll('#skillsModal input[type="checkbox"]');
    //     const selected = Array.from(checkboxes).filter(cb => cb.checked);
    //     const modalText = document.getElementById('modal-selected-text');
        
    //     if (selected.length === 0) {
    //         modalText.textContent = 'Select Skills';
    //     } else if (selected.length === 1) {
    //         modalText.textContent = selected[0].parentElement.textContent.trim();
    //     } else {
    //         modalText.textContent = `${selected.length} skills selected`;
    //     }
    // }

    // Solution 1: Enhance multiple select display
    document.addEventListener('DOMContentLoaded', function() {
        const multiSelect = document.querySelector('.skills-select-multiple');
        if (multiSelect) {
            multiSelect.addEventListener('change', function() {
                const selected = Array.from(this.selectedOptions);
                console.log('Selected skills:', selected.map(opt => opt.text));
            });
        }
    });
</script>
@endsection