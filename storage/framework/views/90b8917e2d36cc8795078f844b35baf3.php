

<?php $__env->startSection('content'); ?>

<?php
    // Define a palette of soft background colors for the cards
    $colors = ['#e9f7ef', '#e8f0fe', '#fef8e7', '#fdeee8', '#eef9f9', '#fce8f3'];
?>

<style>
    /* --- Google Font --- */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* --- Custom Styles --- */
    .admin-applicants-page {
        font-family: 'Poppins', sans-serif;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-weight: 700;
        color: #343a40;
    }

    .applicant-card {
        border: 1px solid #e9ecef;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .applicant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border-color: #007bff;
    }

    .applicant-card .card-header {
        background-color: transparent;
        color: #343a40;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1rem 1.25rem;
    }

    .applicant-card .card-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .applicant-card .card-body {
        flex-grow: 1;
        padding: 1.22rem;
        display: flex;
        flex-direction: column;
    }

    .applicant-card .card-footer {
        background-color: transparent;
        border-top: 1px solid rgba(0,0,0,0.05);
        padding: 0.75rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Updated Styles for the Border-only Status Badges */
    .status-badge {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.25em 0.6em;
        border-radius: 50px;
        background-color: transparent; /* Remove solid background */
        border: 1px solid; /* Add border */
    }

    .status-badge.pending {
        border-color: #ffc107;
        color: #ffc107; /* Set font color */
    }
    .status-badge.accepted {
        border-color: #28a745;
        color: #28a745; /* Set font color */
    }
    .status-badge.rejected {
        border-color: #dc3545;
        color: #dc3545; /* Set font color */
    }

    .no-applications-container {
        text-align: center;
        padding: 4rem 1rem;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
    }

    .no-applications-container i {
        font-size: 4rem;
        color: #007bff;
        margin-bottom: 1.5rem;
    }

    .no-applications-container p {
        font-size: 1.2rem;
        color: #6c757d;
    }

    /* --- Custom Details Button Style --- */
    .btn-details {
        display: inline-flex;
        align-items: center;
        background-color: #343a40;
        color: #fff;
        padding: 5px 6px 5px 14px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.8rem;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-details:hover {
        background-color: #23272b;
        color: #fff;
        text-decoration: none;
    }

    .btn-details .icon-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        background-color: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        margin-left: 10px;
    }

    .btn-details .icon-circle .fas {
        font-size: 0.65rem;
        color: #fff;
        margin: 0;
    }
</style>

<div class="container mt-1 admin-applicants-page">
    <div class="page-header">
        <h5 class="page-title">Internship Applications</h5>
        <form method="GET" action="<?php echo e(route('my.applicants')); ?>" class="d-flex align-items-center">
            <label for="sortBy" class="mb-0 me-2" style="white-space: nowrap;">Sort By:</label>
            <select name="sortBy" id="sortBy" class="form-select form-select-sm" style="max-width: 180px;" onchange="this.form.submit()">
                <option value="created_at_desc" <?php echo e(request('sortBy') === 'created_at_desc' ? 'selected' : ''); ?>>Newest First</option>
                <option value="created_at_asc" <?php echo e(request('sortBy') === 'created_at_asc' ? 'selected' : ''); ?>>Oldest First</option>
            </select>
        </form>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($applications->isEmpty()): ?>
        <div class="no-applications-container">
            <i class="fas fa-folder-open"></i>
            <p>No applications have been received yet.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $color = $colors[$loop->index % count($colors)];
                    $status = $application->status ?? 'pending'; // Fetch status or default to 'pending'
                ?>
                <div class="col-md-4 mb-4">
                    <div class="applicant-card" style="background-color: <?php echo e($color); ?>;">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5><?php echo e($application->internship->title ?? 'Internship Unavailable'); ?></h5>
                            </div>
                            <div>
                                
                                <span class="status-badge <?php echo e(strtolower($status)); ?>"><?php echo e(ucfirst($status)); ?></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                <?php if($application->user): ?>
                                    <span><b>Applicant:</b> <?php echo e($application->user->name); ?></span>
                                <?php else: ?>
                                    <span><b>Applicant:</b> User Not Found</span>
                                <?php endif; ?>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-building"></i>
                                <span><b>Company:</b> <?php echo e($application->internship->company_name ?? 'N/A'); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><b>Location:</b> <?php echo e($application->internship->location ?? 'N/A'); ?></span>
                            </div>
                            <div class="detail-item mt-auto">
                                <i class="fas fa-calendar-check"></i>
                                <span><b>Applied On:</b> <?php echo e($application->created_at->format('d M, Y')); ?></span>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <?php if($application->cv): ?>
                                    
                                    <a href="<?php echo e(Storage::url($application->cv)); ?>" class="btn-details" target="_blank">
                                        View CV
                                        <span class="icon-circle">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </a>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No CV Submitted</p>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex gap-2">
                                <?php if($status === 'pending'): ?>
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#acceptModal<?php echo e($application->id); ?>">
                                    Accept
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo e($application->id); ?>">
                                    Reject
                                </button>
                                <?php endif; ?>

                                <form action="<?php echo e(route('applications.destroy', $application->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="acceptModal<?php echo e($application->id); ?>" tabindex="-1" aria-labelledby="acceptModalLabel<?php echo e($application->id); ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="<?php echo e(route('application.accept', $application->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="acceptModalLabel<?php echo e($application->id); ?>">Accept Application</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message for User</label>
                                        <textarea class="form-control" name="message" rows="3">Congratulations! Your application for the <?php echo e($application->internship->title); ?> position has been accepted. We would like to schedule an interview with you. Please reply to this email to coordinate a time.</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success">Send Acceptance</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="rejectModal<?php echo e($application->id); ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo e($application->id); ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="<?php echo e(route('application.reject', $application->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="rejectModalLabel<?php echo e($application->id); ?>">Reject Application</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message for User</label>
                                        <textarea class="form-control" name="message" rows="3">Thank you for your interest in the <?php echo e($application->internship->title); ?> position. We appreciate the time you took to apply. Your application has been carefully reviewed, but we have decided to move forward with other candidates at this time. We wish you the best of luck in your job search.</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Send Rejection</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.adminMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Docs-backup\ims\resources\views/admin/applicants.blade.php ENDPATH**/ ?>