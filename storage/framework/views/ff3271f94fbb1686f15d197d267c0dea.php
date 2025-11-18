

<?php $__env->startSection("content"); ?>
<div class="container">
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <?php elseif(session('deleted')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo e(session('deleted')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    <div class="row mb-4">
        <!-- Create Internship Button -->
        <div class="col-md-6 d-flex justify-content-start mb-3 mb-md-0">
            <a href="<?php echo e(route('internships.create')); ?>" class="btn btn-success" style="font-weight: bold;">Create Internship</a>
        </div>

        <!-- Search Form -->
        <div class="col-md-6 d-flex justify-content-end">
            <form action="<?php echo e(route('admin.index')); ?>" method="GET" class="d-flex align-items-center" style="max-width: 300px;">
                <input type="text" name="search" value="<?php echo e(request()->get('search')); ?>" class="form-control me-2" placeholder="Search internships">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <!-- Internship List -->
    <div class="container mt-5">
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $internships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $internship): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($internship->title); ?></h5>
                        <p class="card-text"><?php echo e($internship->short_description); ?></p>

                        <!-- Internship Details -->
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-clock me-2"></i>
                            <span class="text-muted">Deadline: <?php echo e($internship->deadline); ?></span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <span class="text-muted"><?php echo e($internship->location); ?></span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-briefcase me-2"></i>
                            <span class="text-muted"><?php echo e($internship->work_type); ?></span>
                        </div>

                        <!-- Action Icons -->
                        <div class="d-flex justify-content-end">
                            <a href="<?php echo e(route('internship.detail', ['id' => $internship->id])); ?>" class="me-3" title="View Details">
                                <i class="fas fa-eye text-primary"></i>
                            </a>
                            <a href="<?php echo e(route('internship.edit', ['id' => $internship->id])); ?>" class="me-3" title="Edit">
                                <i class="fas fa-edit text-warning"></i>
                            </a>
                            <form action="<?php echo e(route('internships.destroy', $internship->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-link p-0" title="Delete">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    No internships available at the moment.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "<?php echo e(session('success')); ?>",
        showConfirmButton: false,
        timer: 1500,
        background: '#d4edda', // Light green background
        iconColor: '#155724' // Dark green icon
    });
</script>
<?php elseif(session('deleted')): ?>
<script>
    Swal.fire({
        icon: 'error', // Red icon
        title: 'Deleted!',
        text: "<?php echo e(session('deleted')); ?>",
        showConfirmButton: false,
        timer: 1500,
        background: '#f8d7da', // Light red background
        iconColor: '#721c24' // Dark red icon
    });
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.adminMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/admin/index.blade.php ENDPATH**/ ?>