

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8 mt-16">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h4 class="text-2xl font-extrabold text-gray-800 mb-2 text-center">My Skills</h4>
        <p class="text-center text-gray-500 mb-8">
            Select the skills that best describe your expertise.
        </p>

        <?php if(session('success')): ?>
            <div class="flex items-center bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-lg" role="alert">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('user.skills.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="flex justify-end mb-4">
                <select id="categoryFilter" class="form-select block w-full sm:w-auto mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <option value="all">All Categories</option>
                    <?php $__currentLoopData = $allSkills->pluck('skill_category')->unique()->filter(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty(trim($category))): ?>
                            <option value="<?php echo e($category); ?>"><?php echo e($category); ?></option>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                            <?php $__empty_1 = true; $__currentLoopData = $allSkills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr data-category="<?php echo e($skill->skill_category); ?>">
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e($index + 1); ?>

                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e($skill->name); ?>

                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo e($skill->skill_category); ?>

                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 text-right">
                                        <div class="flex items-center justify-end">
                                            <input
                                                type="checkbox"
                                                name="skills[]"
                                                id="skill-<?php echo e($skill->id); ?>"
                                                value="<?php echo e($skill->id); ?>"
                                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                                <?php echo e(in_array($skill->id, $userSkills) ? 'checked' : ''); ?>>
                                            <label for="skill-<?php echo e($skill->id); ?>" class="sr-only">Select <?php echo e($skill->name); ?></label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-center text-sm text-gray-500">
                                        No skills available to select at the moment. Please check back later.
                                    </td>
                                </tr>
                            <?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.userMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/skills.blade.php ENDPATH**/ ?>