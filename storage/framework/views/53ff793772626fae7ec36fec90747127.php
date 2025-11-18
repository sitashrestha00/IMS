

<?php $__env->startSection('content'); ?>
<div class="page-header mb-2">
    <div class="row align-items-center">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('superadmin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('companies')); ?>">Companies</a></li>
                    <li class="breadcrumb-item active"><?php echo e($company->name); ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-auto">
            <a href="<?php echo e(route('companies')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Companies
            </a>
        </div>
    </div>
</div>


<div class="row mb-0">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-white text-black py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-1"><?php echo e($company->name); ?></h6>
                <?php if($company->status == 'active'): ?>
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle me-1"></i>Active
                    </span>
                <?php elseif($company->status == 'inactive'): ?>
                    <span class="badge bg-danger">
                        <i class="fas fa-times-circle me-1"></i>Inactive
                    </span>
                <?php else: ?>
                    <span class="badge bg-warning">
                        <i class="fas fa-clock me-1"></i>Pending
                    </span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-md-2 text-center mb-0">
                        <div class="company-logo-large mx-auto mb-0">
                            <i class="fas fa-building"></i>
                        </div>


                    </div>

                    
                    <div class="col-md-9">
                        <div class="row">

                            
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0">
                                    <i class="fas fa-envelope me-1"></i>Email
                                </label>
                                <p class="mb-0 font-weight-bold"><?php echo e($company->email); ?></p>
                            </div>

                            
                            <div class="col-md-4 mb-0">
                                <label class="text-muted small mb-0">
                                    <i class="fas fa-phone me-1"></i>Phone
                                </label>
                                <p class="mb-0 font-weight-bold"><?php echo e($company->contact_number ?? 'N/A'); ?></p>
                            </div>

                            
                            <div class="col-md-4 mb-0">
                                <label class="text-muted small mb-1">
                                    <i class="fas fa-id-card me-1"></i>Company ID
                                </label>
                                <p class="mb-0 font-weight-bold"><?php echo e($company->id); ?></p>
                            </div>

                            
                            <div class="col-md-4 mb-0">
                                <label class="text-muted small mb-1">
                                    <i class="fas fa-calendar me-1"></i>Registered Date
                                </label>
                                <p class="mb-0 font-weight-bold">
                                    <?php echo e($company->created_at?->format('M d, Y') ?? 'N/A'); ?>

                                </p>
                            </div>

                            
                

        
        <div class="col-md-4 mb-3">
            <label class="text-muted small mb-1">
                <i class="fas fa-barcode me-1"></i>PAN Number
            </label>
            <p class="mb-0 font-weight-bold"><?php echo e($company->pan_number ?? 'N/A'); ?></p>
        </div>
        
        
        <div class="col-md-4 mb-3">
            <label class="text-muted small mb-1">
                <i class="fas fa-file-alt me-1"></i>Registration Document
            </label>
            <p class="mb-0 font-weight-bold">
                <?php if($company->document_of_company): ?>
                    
                    <a href="<?php echo e(Storage::url('company_documents/' . $company->document_of_company)); ?>" 
                       target="_blank" 
                       class="text-info text-decoration-none"
                       title="View Document">
                        View Document <i class="fas fa-file-pdf ms-1"></i>
                    </a>
                        <?php else: ?>
                    N/A 
                           <?php endif; ?>
                    </p>
                         </div>

                   
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row mb-0">
    <div class="col-xl-4 col-md-6 mb-0">
        <div class="stats-card primary">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-0">
                        Total Internship Posts
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalInternships); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-briefcase fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-0">
        <div class="stats-card success">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Active Internships
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($activeInternships ?? 0); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-0">
        <div class="stats-card info">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Total Applications
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalApplications); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-file-alt fa-2x text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-briefcase me-2"></i>Internship Posts by <?php echo e($company->name); ?>

                </h6>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Search internships..." style="width: 250px;">
                    <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="internshipsTable">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Position Title</th>
                                <th>Location</th>
                                <th>Duration</th>
                                <th>Posted Date</th>
                                <th>Status</th>
                                <th>Applications</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $internships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $internship): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($internships->firstItem() + $index); ?></td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold"><?php echo e($internship->title); ?></div>

                                        </div>
                                    </td>
                                    <td>

                                        <?php echo e($internship->location ?? 'Not specified'); ?>

                                    </td>
                                    <td>

                                        <?php echo e($internship->duration ?? 'N/A'); ?>

                                    </td>
                                    <td><?php echo e($internship->created_at?->format('M d, Y') ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if($internship->status == 'active'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Active
                                            </span>
                                        <?php elseif($internship->status == 'inactive'): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i>Inactive
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-ban me-1"></i>Closed
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo e($internship->applications_count ?? 0); ?> Applications
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('internship.details', $internship->id)); ?>" 
                                               class="action-icon-btn text-info" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                             <form action="<?php echo e(route('internships.remove', $internship->id)); ?>" method="POST" style="display:inline;">
                                                 <?php echo csrf_field(); ?>
                                                 <?php echo method_field('DELETE'); ?>
                                                 <button type="submit" class="action-icon-btn text-danger border-0 bg-transparent" title="Delete Company" onclick="return confirm('Are you sure you want to delete this company?');">
                                                     <i class="fas fa-trash"></i>
                                                 </button>
                                             </form>
                                        </div>
                                    </td>
                                    
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-briefcase fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No internship posts found for this company</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($internships->hasPages()): ?>
                    <div class="custom-pagination-wrapper">
                        <div class="pagination-info">
                            Showing <?php echo e($internships->firstItem() ?? 0); ?> to <?php echo e($internships->lastItem() ?? 0); ?>

                            of <?php echo e($internships->total()); ?> entries
                        </div>
                        <div class="custom-pagination">
                            <ul class="pagination-list">
                                
                                <?php if($internships->onFirstPage()): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </span>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo e($internships->previousPageUrl()); ?>" rel="prev">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </a>
                                    </li>
                                <?php endif; ?>

                                
                                <?php $__currentLoopData = $internships->getUrlRange(1, $internships->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($page == $internships->currentPage()): ?>
                                        <li class="page-item active">
                                            <span class="page-link"><?php echo e($page); ?></span>
                                        </li>
                                    <?php else: ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <?php if($internships->hasMorePages()): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo e($internships->nextPageUrl()); ?>" rel="next">
                                            Next <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            Next <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* New style for icon-only action buttons */
    .action-icon-btn {
        background: none;
        border: none;
        padding: 0.25rem 0.5rem;
        cursor: pointer;
        transition: color 0.2s ease;
        font-size: 1rem; /* Adjust icon size if needed */
    }

    .action-icon-btn:hover {
        /* Darken the color slightly on hover */
        opacity: 0.8;
    }
    
    /* Removed default button styles from the global .btn-group .btn */
    .btn-group .action-icon-btn {
        padding: 0 4px; /* Minimal horizontal padding */
        margin: 0;
    }
    
    .company-logo-large {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 3rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .stats-card {
        background: #fff;
        border-radius: 8px;
        padding: 1.25rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 4px solid;
        transition: transform 0.2s;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .stats-card.primary {
        border-left-color: #4e73df;
    }

    .stats-card.success {
        border-left-color: #1cc88a;
    }

    .stats-card.info {
        border-left-color: #36b9cc;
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
        color: #858796;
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

    .gap-2 {
        gap: 0.5rem !important;
    }

    .card {
        border: none;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e3e6f0;
    }

    /* Make the heading text white for the primary card header */
    .card-header.bg-primary h6 {
        color: #fff !important;
    }

    label.text-muted {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Custom Pagination Styles */
    .custom-pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #e3e6f0;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        color: #858796;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .custom-pagination {
        display: flex;
        justify-content: center;
    }

    .pagination-list {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
        align-items: center;
    }

    .page-item {
        display: inline-block;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.75rem;
        min-height: 38px;
        font-size: 0.875rem;
        font-weight: 500;
        color: #4e73df;
        text-decoration: none;
        background-color: #fff;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        transition: all 0.2s ease;
        cursor: pointer;
        gap: 0.5rem;
    }

    .page-link:hover {
        color: #fff;
        background-color: #4e73df;
        border-color: #4e73df;
    }

    .page-item.active .page-link {
        color: #fff;
        background-color: #4e73df;
        border-color: #4e73df;
        font-weight: 600;
    }

    .page-item.disabled .page-link {
        color: #858796;
        pointer-events: none;
        background-color: #f8f9fc;
        border-color: #e3e6f0;
        opacity: 0.6;
        cursor: not-allowed;
    }

    .page-link i {
        font-size: 0.75rem;
    }

    /* Hide default Laravel pagination */
    nav[role="navigation"] {
        display: none !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .custom-pagination-wrapper {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .pagination-info {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .page-link {
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
            min-height: 34px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#internshipsTable tbody tr');

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Status filter functionality
    document.getElementById('statusFilter').addEventListener('change', function() {
        const filterValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#internshipsTable tbody tr');

        tableRows.forEach(row => {
            if (filterValue === '') {
                row.style.display = '';
            } else {
                const statusBadge = row.querySelector('.badge');
                if (statusBadge) {
                    const statusText = statusBadge.textContent.toLowerCase();
                    row.style.display = statusText.includes(filterValue) ? '' : 'none';
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/superCompanyDetails.blade.php ENDPATH**/ ?>