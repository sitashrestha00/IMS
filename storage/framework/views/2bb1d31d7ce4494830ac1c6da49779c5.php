

<?php $__env->startSection('content'); ?>

<?php
    // Define a palette of soft background colors for the cards
    $colors = ['#e9f7ef', '#e8f0fe', '#fef8e7', '#fdeee8', '#eef9f9', '#fce8f3'];
?>

<style>
    /* --- Google Font --- */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* --- Custom Styles --- */
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .page-title {
        font-weight: 700;
        color: #343a40;
        margin-bottom: 2rem;
    }

    .application-card {
        border: 1px solid #000000;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }

    .application-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border-color: #007bff;
    }

    .application-card .card-header {
        background-color: transparent;
        color: #343a40;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1rem 1.25rem;
    }

    .application-card .card-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .application-card .card-body {
        flex-grow: 1;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
    }

    .application-card .card-footer {
        background-color: transparent;
        border-top: 1px solid rgba(0,0,0,0.05);
        padding: 0.75rem 1.25rem;
        display: flex;
        justify-content: flex-end;
    }

    /* Updated Styles for the Border-only Status Badges */
    .application-status-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.75rem;
        text-transform: capitalize;
        display: flex;
        align-items: center;
        gap: 6px;
        background-color: transparent; /* Set background to transparent */
        box-shadow: none; /* Remove box-shadow to prevent a "filled" look */
        border: 1px solid; /* Add a border */
    }

    .status-accepted {
        border-color: #28a745;
        color: #28a745; /* Set font color to green */
    }

    .status-rejected {
        border-color: #dc3545;
        color: #dc3545; /* Set font color to red */
    }

    .status-pending {
        border-color: #ffc107;
        color: #ffc107; /* Set font color to yellow */
    }

    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .detail-item .fas {
        width: 20px;
        text-align: center;
        margin-right: 10px;
        color: #007bff;
    }

    /* Style for unavailable internships */
    .unavailable-internship {
        background-color: #f8f9fa !important;
        border-color: #dee2e6;
    }

    .unavailable-internship .card-header h5 {
        color: #6c757d;
    }

    .unavailable-internship .detail-item .fas {
        color: #6c757d;
    }

    .unavailable-internship .card-body p {
        color: #6c757d;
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
        margin-bottom: 1.5rem;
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
    /* --- End Custom Button Style --- */

</style>

<div class="container py-20">
    <h2 class="page-title">My Applications</h2>

    <?php if($applications->isEmpty()): ?>
        <div class="no-applications-container">
            <i class="fas fa-file-alt"></i>
            <p>You haven't applied for any internships yet.</p>
            <a href="<?php echo e(route('internships.index')); ?>" class="btn btn-primary">Browse Internships</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                // Cycle through the colors array for each card
                $color = $colors[$loop->index % count($colors)];
            ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="application-card <?php if(!$application->internship): ?> unavailable-internship <?php endif; ?>" style="background-color: <?php echo e($color); ?>;">

                    
                    <?php if($application->status === 'accepted'): ?>
                        <div class="application-status-badge status-accepted">
                            <i class="fas fa-check-circle"></i> Accepted
                        </div>
                    <?php elseif($application->status === 'rejected'): ?>
                        <div class="application-status-badge status-rejected">
                            <i class="fas fa-times-circle"></i> Rejected
                        </div>
                    <?php else: ?>
                        <div class="application-status-badge status-pending">
                            <i class="fas fa-hourglass-half"></i> Pending
                        </div>
                    <?php endif; ?>

                    <div class="card-header">
                        <?php if($application->internship): ?>
                            <h5><?php echo e($application->internship->title); ?></h5>
                        <?php else: ?>
                            <h5>Internship Unavailable</h5>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if($application->internship): ?>
                            <div class="detail-item">
                                <i class="fas fa-building"></i>
                                <span><?php echo e($application->internship->company_name); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo e($application->internship->location); ?></span>
                            </div>
                        <?php else: ?>
                            <p>The details for this internship are no longer available.</p>
                        <?php endif; ?>
                        <div class="detail-item mt-auto">
                            <i class="fas fa-calendar-check"></i>
                            <span>Applied On: <?php echo e($application->created_at->format('d M, Y')); ?></span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <?php if($application->cv): ?>
                            <a href="<?php echo e(Storage::url($application->cv)); ?>" class="btn-details" target="_blank">
                                View CV
                                <span class="icon-circle">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </a>
                        <?php else: ?>
                            <p class="text-center text-muted mb-0">No CV Submitted</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.userMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Docs-backup\ims\resources\views/applications.blade.php ENDPATH**/ ?>