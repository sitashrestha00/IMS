

<?php $__env->startSection('content'); ?>
<div class="page-header mb-1">
    <div class="row align-items-center">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('superadmin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('companies')); ?>">Companies</a></li>
                    <li class="breadcrumb-item">
                        <a href=""><?php echo e($company->name); ?></a>
                    </li>
                    <li class="breadcrumb-item active"><?php echo e($internship->title); ?></li>
                </ol>
            </nav>
            
        </div>
        
    </div>
</div>

<div class="row">
    
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-secondary text-white ">
                <h6 class="m-0 text-white">Post Description</h6>
            </div>
            <div class="card-body">
                <h6 class="font-weight-bold mb-1"><i class="fas fa-info-circle me-2 text-primary"></i>Short Description</h6>
                <p class="mb-4"><?php echo e($internship->short_description); ?></p>

                <h6 class="font-weight-bold mb-3"><i class="fas fa-file-alt me-2 text-primary"></i>Job Description</h6>
                <div class="text-muted p-2 border rounded mb-4">
                    <?php echo e($internship->job_description); ?>

                </div>

                <h6 class="font-weight-bold mb-3"><i class="fas fa-tasks me-2 text-primary"></i>Responsibilities</h6>
                <div class="text-muted p-2 border rounded">
                    <?php echo e($internship->responsibilities); ?>

                </div>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-secondary text-white ">
                <h6 class="m-0 font-weight-bold text-white">Post Metrics</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span class="text-muted font-weight-bold"><i class="fas fa-users me-2"></i>Total Applicants</span>
                    <span class="badge bg-primary text-white p-2"><?php echo e($internship->applications->count()); ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span class="text-muted font-weight-bold"><i class="fas fa-map-marker-alt me-2"></i>Location</span>
                    <span><?php echo e($internship->location); ?> (<?php echo e($internship->work_type); ?>)</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span class="text-muted font-weight-bold"><i class="fas fa-clock me-2"></i>Duration</span>
                    <span><?php echo e($internship->duration); ?> (<?php echo e($internship->job_type); ?>)</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <span class="text-muted font-weight-bold"><i class="fas fa-money-bill-wave me-2"></i>Salary</span>
                    <span><?php echo e($internship->salary ?? 'Negotiable'); ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <span class="text-muted font-weight-bold"><i class="fas fa-calendar-times me-2"></i>Deadline</span>
                    <span><?php echo e(\Carbon\Carbon::parse($internship->deadline)->format('M d, Y')); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-0">
            <div class="card-header me-8 d-flex justify-content-between align-items-center bg-secondary ">
                <h6 class="m-0 font-weight-bold">
                   Applicants for <?php echo e($internship->title); ?>

                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="applicantsTable">
                        <thead>
                            <tr>
                                <th>Applicant Name</th>
                                <th>Email</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                
                              
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $internship->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="font-weight-bold"><?php echo e($application->user->name ?? 'N/A'); ?></div>
                                    </td>
                                    <td><?php echo e($application->user->email ?? 'N/A'); ?></td>
                                    <td><?php echo e($application->created_at?->format('M d, Y') ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if($application->status == 'accepted'): ?>
                                            <span class="badge bg-success">Accepted</span>
                                        <?php elseif($application->status == 'rejected'): ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No applications found for this post yet.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* New styles for badge colors and icons */
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000 !important;
    }
    
    /* Global styles copied from previous context for consistency */
    .action-icon-btn {
        background: none;
        border: none;
        padding: 0.25rem 0.5rem;
        cursor: pointer;
        transition: color 0.2s ease;
        font-size: 1rem;
    }
    .action-icon-btn:hover {
        opacity: 0.8;
    }
    .btn-group .action-icon-btn {
        padding: 0 4px;
        margin: 0;
    }
    .page-header {
        padding-bottom: 1rem;
        border-bottom: 2px solid #e3e6f0;
    }
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #060714;
    }
    .breadcrumb-item a {
        color: #4e73df;
        text-decoration: none;
    }
    .breadcrumb-item a:hover {
        text-decoration: underline;
    }
    .table thead th {
        background-color: #f8f9fc;
        color: #5a5c69;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        border-bottom: 2px solid #e3e6f0;
        padding: 0.75rem;
    }
    .table tbody tr {
        transition: all 0.2s;
    }
    .table tbody tr:hover {
        background-color: #f8f9fc;
        transform: scale(1.01);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .table td {
        vertical-align: middle;
        padding: 0.75rem;
    }
    .card {
        border: none;
        
        
    }
    .card-header h6 { 
        color: #f5f9fc !important; 
         
    } 
    
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/superInternshipDetails.blade.php ENDPATH**/ ?>