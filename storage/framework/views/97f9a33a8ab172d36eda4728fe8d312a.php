

<?php $__env->startSection("content"); ?>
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

    /* COMPLETELY REWRITTEN Custom Dropdown Styles with higher specificity */
    .skills-dropdown-container .dropdown-check-list {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        border: 1px solid #e0e6ed !important;
        border-radius: 8px !important;
        background-color: #fff !important;
    }

    .skills-dropdown-container .dropdown-check-list .anchor {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 10px 15px !important;
        cursor: pointer !important;
        background-color: #fff !important;
        border: none !important;
        border-radius: 8px !important;
        min-height: 42px !important;
        font-size: 0.9rem !important;
        color: #495057 !important;
        user-select: none !important;
    }

    .skills-dropdown-container .dropdown-check-list .anchor::after {
        content: "▼" !important;
        font-size: 12px !important;
        color: #6c757d !important;
        transition: transform 0.3s ease !important;
    }

    .skills-dropdown-container .dropdown-check-list.active .anchor::after {
        transform: rotate(180deg) !important;
    }

    .skills-dropdown-container .dropdown-check-list .anchor:hover {
        background-color: #f8f9fa !important;
    }

    /* Dropdown Items */
    .skills-dropdown-container .dropdown-items {
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        right: 0 !important;
        background-color: #fff !important;
        border: 1px solid #e0e6ed !important;
        border-top: none !important;
        border-radius: 0 0 8px 8px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        z-index: 10000 !important;
        max-height: 250px !important;
        overflow-y: auto !important;
        display: none !important;
    }

    .skills-dropdown-container .dropdown-check-list.active .dropdown-items {
        display: block !important;
    }

    .skills-dropdown-container .dropdown-item {
        padding: 10px 15px !important;
        border-bottom: 1px solid #f1f3f4 !important;
        cursor: pointer !important;
        transition: background-color 0.2s ease !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.9rem !important;
    }

    .skills-dropdown-container .dropdown-item:last-child {
        border-bottom: none !important;
    }

    .skills-dropdown-container .dropdown-item:hover {
        background-color: #f8f9fa !important;
    }

    .skills-dropdown-container .dropdown-item input[type="checkbox"] {
        margin-right: 10px !important;
        cursor: pointer !important;
        accent-color: #5e72e4 !important;
    }

    .skills-dropdown-container .dropdown-item label {
        cursor: pointer !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        font-size: 0.9rem !important;
        color: #495057 !important;
    }

    /* Override any conflicting styles */
    .skills-dropdown-container * {
        box-sizing: border-box !important;
    }
</style>

<div class="container">
    <div class="card">
        <h2 class="text-center">Edit Internship</h2>
        <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('internship.update', $internship->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Internship Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo e(old('title', $internship->title)); ?>" placeholder="e.g., Software Engineering Intern" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo e(old('company_name', $internship->company_name)); ?>" placeholder="e.g., Google" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Company Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email', $internship->email)); ?>" placeholder="e.g., hr@google.com" required>
            </div>
            
            <div class="mb-3">
                <label for="short_description" class="form-label">Short Description</label>
                <input type="text" class="form-control" id="short_description" name="short_description" value="<?php echo e(old('short_description', $internship->short_description)); ?>" placeholder="A short overview of the role" required>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="deadline" class="form-label">Application Deadline</label>
                        <input type="date" class="form-control" id="deadline" name="deadline" value="<?php echo e(old('deadline', $internship->deadline)); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" value="<?php echo e(old('location', $internship->location)); ?>" placeholder="e.g., New York, NY" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="work_type" class="form-label">Work Type</label>
                        <select class="form-select" id="work_type" name="work_type" required>
                            <option value="Remote" <?php echo e(old('work_type', $internship->work_type) == 'Remote' ? 'selected' : ''); ?>>Remote</option>
                            <option value="Onsite" <?php echo e(old('work_type', $internship->work_type) == 'Onsite' ? 'selected' : ''); ?>>Onsite</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="job_type" class="form-label">Job Type</label>
                        <select class="form-select" id="job_type" name="job_type" required>
                            <option value="Full Time" <?php echo e(old('job_type', $internship->job_type) == 'Full Time' ? 'selected' : ''); ?>>Full Time</option>
                            <option value="Part Time" <?php echo e(old('job_type', $internship->job_type) == 'Part Time' ? 'selected' : ''); ?>>Part Time</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" class="form-control" id="duration" name="duration" value="<?php echo e(old('duration', $internship->duration)); ?>" placeholder="e.g., 3-6 months" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="salary" class="form-label">Salary</label>
                <input type="text" class="form-control" id="salary" name="salary" value="<?php echo e(old('salary', $internship->salary)); ?>" placeholder="e.g., $20/hr (optional)">
            </div>

            <div class="mb-3">
                <label for="job_description" class="form-label">Job Description</label>
                <textarea class="form-control" id="job_description" name="job_description" rows="4" placeholder="Provide a detailed description of the role and what the intern will do." required><?php echo e(old('job_description', $internship->job_description)); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="responsibilities" class="form-label">Responsibilities</label>
                <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4" placeholder="List the key responsibilities of the intern." required><?php echo e(old('responsibilities', $internship->responsibilities)); ?></textarea>
            </div>
            
            
            <div class="mb-3">
                <label class="form-label">Skills Required</label>
                <div class="skills-dropdown-container">
                    <div id="skillsDropdown" class="dropdown-check-list">
                        <div class="anchor">
                            <span id="dropdownText">Select Skills</span>
                        </div>
                        <div class="dropdown-items">
                            <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="dropdown-item">
                                    <label>
                                        <input type="checkbox" name="skills[]" value="<?php echo e($skill->id); ?>" 
                                               <?php echo e(in_array($skill->id, $internship->skills->pluck('id')->toArray()) ? 'checked' : ''); ?>>
                                        <?php echo e($skill->name); ?>

                                    </label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Internship</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing skills dropdown...');
    
    const dropdown = document.getElementById('skillsDropdown');
    const anchor = dropdown.querySelector('.anchor');
    const dropdownText = document.getElementById('dropdownText');
    const dropdownItems = dropdown.querySelector('.dropdown-items');
    const checkboxes = dropdownItems.querySelectorAll('input[type="checkbox"]');
    
    // Check if all elements are found
    if (!dropdown || !anchor || !dropdownText || !dropdownItems) {
        console.error('Dropdown elements not found!');
        return;
    }
    
    console.log('All dropdown elements found successfully');
    
    // Function to update the display text
    function updateDropdownText() {
        const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
        
        if (checkedBoxes.length === 0) {
            dropdownText.textContent = 'Select Skills';
        } else if (checkedBoxes.length === 1) {
            const skillName = checkedBoxes[0].parentElement.textContent.trim();
            dropdownText.textContent = skillName;
        } else {
            dropdownText.textContent = `${checkedBoxes.length} skills selected`;
        }
    }
    
    // Initialize the text on page load
    updateDropdownText();
    
    // Toggle dropdown on anchor click
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Anchor clicked - toggling dropdown');
        dropdown.classList.toggle('active');
        
        // Close other dropdowns if any
        document.querySelectorAll('.dropdown-check-list.active').forEach(function(otherDropdown) {
            if (otherDropdown !== dropdown) {
                otherDropdown.classList.remove('active');
            }
        });
    });
    
    // Handle checkbox changes
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            console.log(`Checkbox ${this.value} changed to ${this.checked}`);
            updateDropdownText();
        });
    });
    
    // Prevent dropdown from closing when clicking inside
    dropdownItems.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });
    
    // Keyboard support
    anchor.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            anchor.click();
        }
    });
    
    // Escape key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && dropdown.classList.contains('active')) {
            dropdown.classList.remove('active');
        }
    });
    
    console.log('Skills dropdown initialized successfully');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.adminMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Docs-backup\ims\resources\views/admin/edit.blade.php ENDPATH**/ ?>