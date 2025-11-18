

<?php $__env->startSection("content"); ?>
<div class="container">
    <div class="row">
       
        <div class="col-md-8">
            <div class="card-detail" style="margin-left: -15px; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: none; padding: 20px;">
                    <div>
                        <h4 style="margin-bottom: 5px; font-weight: bold;"><?php echo e($internship->title); ?></h4>
                        <p style="margin-bottom: 0; font-family: 'Arial', sans-serif;  color: #555;">Offered by <strong><?php echo e($internship->company_name); ?></strong></p>

                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="icon-text">
                                <i class="fas fa-dollar-sign"></i>
                                <span><b>Salary: </b>Rs.<?php echo e($internship->salary); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-laptop-house"></i>
                                <span><b>Work Type:</b> <?php echo e($internship->work_type); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-level-up-alt"></i>
                                <span><b>Type:</b> <?php echo e($internship->job_type); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-hourglass"></i>
                                <span><b>Duration:</b> <?php echo e($internship->duration); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><b>Location:</b> <?php echo e($internship->location); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-envelope"></i>
                                <span><b>Apply at:</b> <?php echo e($internship->email); ?></span>
                            </div>
                            <div class="icon-text">
                                <i class="fas fa-calendar-alt"></i>
                                <span><b>Application Ends at: </b> <?php echo e($internship->deadline); ?>!</span>
                            </div>
                        </div>
                        <div class="col-md-6" style="padding-left: 0px; padding-right: 2px;"> <!-- Left alignment -->
                            <p><strong>Job Description:</strong></p>
                            <p><?php echo e($internship->job_description); ?></p>
                            <p><strong>Responsibilities of the Candidate:</strong></p>
                            <ul>
                                <?php $__currentLoopData = explode(',', $internship->responsibilities); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $responsibility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e(trim($responsibility)); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar -->

    </div>
</div>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.adminMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/admin/detailed.blade.php ENDPATH**/ ?>