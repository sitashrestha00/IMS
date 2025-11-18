

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h4 class="mb-0">User Profile: <?php echo e($user->name); ?></h4>
        </div>
        <div class="col-auto">
            
            <a href="<?php echo e(route('superadmin.users.index')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; background-color: #4e73df; color: white; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="card-title"><?php echo e($user->name); ?></h5>
                        <p class="text-muted"><?php echo e($user->email); ?></p>

                        <span class="badge <?php echo e($user->status == 'active' ? 'bg-success' : ($user->status == 'inactive' ? 'bg-danger' : 'bg-warning')); ?>">
                            <i class="fas fa-circle me-1"></i> <?php echo e(ucfirst($user->status)); ?>

                        </span>

                        
                        <div class="mt-3">
                            <form action="<?php echo e(route('superadmin.users.toggle-status', $user->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" name="status" value="<?php echo e($user->status == 'active' ? 'inactive' : 'active'); ?>" 
                                    class="btn btn-sm btn-<?php echo e($user->status == 'active' ? 'danger' : 'success'); ?> mt-2">
                                    <i class="fas fa-<?php echo e($user->status == 'active' ? 'ban' : 'check'); ?> me-1"></i> 
                                    <?php echo e($user->status == 'active' ? 'Deactivate User' : 'Activate User'); ?>

                                </button>
                            </form>
                        </div>
                    </div>

                    
                    <div class="col-md-9">
                        <h6 class="mb-3 text-primary"><i class="fas fa-info-circle me-1"></i> Basic Information</h6>
                        
                        <div class="row">
                            
                            
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-envelope me-1"></i> Email</label>
                                <p class="mb-0 font-weight-bold"><?php echo e($user->email); ?></p>
                            </div>

                            
                            

                            
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-calendar-alt me-1"></i> Registered Date</label>
                                <p class="mb-0 font-weight-bold"><?php echo e($user->created_at?->format('M d, Y') ?? 'N/A'); ?></p>
                            </div>
                            
                            
                            
                                     

                        </div>
                        
                        <hr class="my-4">

                        
                        <h6 class="mb-3 text-primary"><i class="fas fa-wrench me-1"></i> Skills</h6>
                        <div class="skills-list">
                            <?php if($user->skills->isNotEmpty()): ?>
                                <?php $__currentLoopData = $user->skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge bg-secondary me-2 mb-2 p-2 rounded-pill"><?php echo e($skill->name); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-muted">This user has not listed any skills yet.</p>
                            <?php endif; ?>
                        </div>

                        <hr class="my-4">

                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.superMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/user-details.blade.php ENDPATH**/ ?>