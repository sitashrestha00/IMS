

<?php $__env->startSection('content'); ?>
<style>
.skills-container {
    max-width: 1230px;
    margin: 0 auto;
    padding: 2rem 1rem;
    margin-top: 0rem;
}

.skills-header {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 0.5rem 0.5rem 0 0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.skills-header h2 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.skills-header p {
    color: #ddd6fe;
    font-size: 0.75rem;
    margin: 0;
}

.skills-content {
    background: white;
    border-radius: 0 0 0.5rem 0.5rem;
    box-shadow: 0 4px 6px -1-rgba(0, 0, 0, 0.1);
    padding: 2rem;
}

.success-message {
    background-color: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
}

.success-icon {
    width: 1.25rem;
    height: 1.25rem;
    margin-right: 0.75rem;
    color: #10b981;
}

.add-skill-section {
    background-color: #f9fafb;
    padding: 1.5rem;
    border-radius: 0.5rem;
    margin-bottom: 2rem;
    border: 1px solid #e5e7eb;
}

.add-skill-title {
    font-size: 1.12rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.8rem;
}

.form-group {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.form-input {
    flex: 1;
    min-width: 230px;
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    transition: all 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-primary {
    background-color: #000306;
    color: white;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 0.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary:hover {
    background-color: #2563eb;
}

.skills-section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.skill-count {
    background-color: #dbeafe;
    color: #1d4ed8;
    padding: 0.25rem 0.5rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 500;
    margin-left: 0.5rem;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.skill-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.75rem;
    transition: all 0.2s;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.skill-card:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.skill-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.skill-name {
    font-weight: 600;
    color: #1f2937;
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.skill-actions {
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transition: opacity 0.2s;
}

.skill-card:hover .skill-actions {
    opacity: 1;
}

.skill-action-btn {
    padding: 0.25rem;
    border: none;
    background: none;
    color: #9ca3af;
    cursor: pointer;
    border-radius: 0.25rem;
    transition: color 0.2s;
}

.skill-action-btn:hover.edit {
    color: #3b82f6;
}

.skill-action-btn:hover.delete {
    color: #ef4444;
}

.skill-category {
    display: inline-block;
    padding: 0.25rem 0.6rem;
    border-radius: 9999px;
    font-size: 0.7rem;
    font-weight: 500;
    margin-top: 0.5rem;
}

/* Dynamic color classes for categories */
.category-color-1 { background-color: #e0f2fe; color: #0284c7; }
.category-color-2 { background-color: #ecfdf5; color: #059669; }
.category-color-3 { background-color: #fef3c7; color: #d97706; }
.category-color-4 { background-color: #ede9fe; color: #7c3aed; }
.category-color-5 { background-color: #fee2e2; color: #dc2626; }
.category-color-6 { background-color: #e5e7eb; color: #4b5563; }
.category-color-7 { background-color: #dbeafe; color: #2563eb; }
.category-color-8 { background-color: #d1fae5; color: #10b981; }


.empty-state {
    text-align: center;
    padding: 3rem;
    background-color: #f9fafb;
    border-radius: 0.5rem;
}

.empty-state-icon {
    width: 3rem;
    height: 3rem;
    margin: 0 auto 1rem;
    color: #9ca3af;
}

.empty-state h3 {
    font-size: 1.125rem;
    font-weight: 500;
    color: #111827;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #6b7280;
    margin: 0;
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 1rem;
}

.modal.show {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 0.5rem;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 28rem;
    padding: 1.5rem;
}

.modal-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 1rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-secondary {
    background-color: #e5e7eb;
    color: #374151;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-secondary:hover {
    background-color: #d1d5db;
}

.btn-danger {
    background-color: #ef4444;
    color: white;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-danger:hover {
    background-color: #dc2626;
}

.delete-modal-content {
    text-align: center;
}

.delete-icon {
    width: 3rem;
    height: 3rem;
    margin: 0 auto 1rem;
    background-color: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.delete-icon svg {
    width: 1.5rem;
    height: 1.5rem;
    color: #dc2626;
}

.error-message {
    color: #dc2626;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

@media (max-width: 640px) {
    .skills-container { padding: 1rem; }
    .skills-header { padding: 0.75rem 1rem; }
    .skills-header h2 { font-size: 1.125rem; }
    .skills-content { padding: 1.5rem; }
    .form-group { flex-direction: column; }
    .form-input { min-width: 100%; }
    .skills-grid { grid-template-columns: 1fr; }
    .skills-section-title { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
}
</style>

<div class="skills-container mt-0">
    <div class="skills-header">
        <h2>Manage Skills</h2>
    </div>

    <div class="skills-content">
        <?php if(session('success')): ?>
            <div class="success-message">
                <svg class="success-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <div class="add-skill-section">
            <h4 class="add-skill-title">Add New Skill</h4>
            <form action="<?php echo e(route('skills.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <select id="skillCategorySelect" class="form-input" required>
                        <option value="" disabled selected>Select or Add Category</option>
                        
                        <?php $__currentLoopData = $skills->pluck('skill_category')->unique()->filter(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!empty(trim($category))): ?>
                                <option value="<?php echo e($category); ?>"><?php echo e($category); ?></option>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <option value="new_category">Add New Category</option>
                    </select>

                    <input 
                        type="text" 
                        id="newCategoryInput" 
                        class="form-input" 
                        placeholder="Enter new category name..."
                        style="display: none;">

                    <input 
                        type="text" 
                        name="name" 
                        class="form-input" 
                        placeholder="e.g., React, Laravel, Python, Docker..."
                        required>
                    <button type="submit" class="btn-primary">Add Skill</button>
                </div>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error-message"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php $__errorArgs = ['skill_category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error-message"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </form>
        </div>

        <div>
            <div class="skills-section-title">
                <span>
                    Existing Skills
                    <?php if(count($skills) > 0): ?>
                        <span class="skill-count"><?php echo e(count($skills)); ?></span>
                    <?php endif; ?>
                </span>
            </div>
            
            <?php
                function getCategoryColorClass($category) {
                    $category = trim(strtolower($category));
                    $colors = [
                        'category-color-1',
                        'category-color-2',
                        'category-color-3',
                        'category-color-4',
                        'category-color-5',
                        'category-color-6',
                        'category-color-7',
                        'category-color-8',
                    ];
                    $index = abs(crc32($category)) % count($colors);
                    return $colors[$index];
                }
            ?>

            <?php if(count($skills) > 0): ?>
                <div class="skills-grid">
                    <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="skill-card">
                            <div class="skill-header">
                                <span class="skill-name"><?php echo e($skill->name); ?></span>
                                <div class="skill-actions">
                                    <button onclick="editSkill(<?php echo e($skill->id); ?>, '<?php echo e(addslashes($skill->name)); ?>', '<?php echo e(addslashes($skill->skill_category)); ?>')" 
                                            class="skill-action-btn edit" title="Edit">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="deleteSkill(<?php echo e($skill->id); ?>, '<?php echo e(addslashes($skill->name)); ?>')" 
                                            class="skill-action-btn delete" title="Delete">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            
                            <span class="skill-category <?php echo e(getCategoryColorClass($skill->skill_category)); ?>"><?php echo e($skill->skill_category); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <h3>No skills yet</h3>
                    <p>Get started by adding your first skill above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h3 class="modal-title">Edit Skill</h3>
        <form id="editForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <label for="editName" class="form-label">Skill Name</label>
            <input type="text" id="editName" name="name" class="form-input" required>
            
            <label for="editCategory" class="form-label mt-4">Skill Category</label>
            <input type="text" id="editCategory" name="skill_category" class="form-input" required>

            <div class="modal-actions">
                <button type="button" onclick="closeEditModal()" class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="delete-modal-content">
            <div class="delete-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="modal-title">Delete Skill</h3>
            <p>Are you sure you want to delete "<span id="deleteSkillName"></span>"? This action cannot be undone.</p>
            <div class="modal-actions">
                <button type="button" onclick="closeDeleteModal()" class="btn-secondary">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Hide the new category input by default on the add form
document.addEventListener('DOMContentLoaded', (event) => {
    const newCategoryInput = document.getElementById('newCategoryInput');
    newCategoryInput.style.display = 'none';
    newCategoryInput.removeAttribute('name');
});

// Show/hide the new category input on the add form
document.getElementById('skillCategorySelect').addEventListener('change', function() {
    const newCategoryInput = document.getElementById('newCategoryInput');
    const skillCategorySelect = this;

    if (skillCategorySelect.value === 'new_category') {
        newCategoryInput.style.display = 'block';
        newCategoryInput.setAttribute('name', 'skill_category');
        newCategoryInput.setAttribute('required', 'required');
        newCategoryInput.focus();
        skillCategorySelect.removeAttribute('name');
        skillCategorySelect.removeAttribute('required');
    } else {
        newCategoryInput.style.display = 'none';
        newCategoryInput.removeAttribute('name');
        newCategoryInput.removeAttribute('required');
        newCategoryInput.value = '';
        skillCategorySelect.setAttribute('name', 'skill_category');
        skillCategorySelect.setAttribute('required', 'required');
    }
});

// New JavaScript to populate and show the edit modal
function editSkill(id, name, category) {
    document.getElementById('editName').value = name;
    document.getElementById('editForm').action = '/admin/skills/' + id;
    
    // Set the value of the text input field to the current category
    document.getElementById('editCategory').value = category;

    // Show the modal
    document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
}

function deleteSkill(id, name) {
    document.getElementById('deleteSkillName').textContent = name;
    document.getElementById('deleteForm').action = '/admin/skills/' + id;
    document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        closeEditModal();
        closeDeleteModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
        closeDeleteModal();
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.adminMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/admin/skills/index.blade.php ENDPATH**/ ?>