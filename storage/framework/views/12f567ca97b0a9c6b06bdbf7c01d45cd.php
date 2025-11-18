

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h4 class="mb-0">Companies Management</h4>
        </div>
    </div>
</div>

<div class="row mb-0">
    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card primary">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Companies
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalCompanies); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-building fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card success">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Active Companies
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($activeCompanies); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card warning">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Pending Approval
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($pendingCompanies); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-clock fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card danger">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Inactive Companies
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($inactiveCompanies); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-ban fa-2x text-danger"></i>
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
                    <i class="fas fa-list me-2"></i>All Companies
                </h6>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Search companies..." style="width: 250px;">
                    <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="companiesTable">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Company Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Registered Date</th>
                                <th>PAN Number</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($companies->firstItem() + $index); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div class=""><?php echo e($company->name); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo e($company->email); ?></td>
                                    <td><?php echo e($company->contact_number ?? 'N/A'); ?></td>
                                    
                                    
                                    <td>
                                        <form method="POST" action="<?php echo e(route('companies.toggle-status', $company->id)); ?>" id="status-form-<?php echo e($company->id); ?>">
                                            <?php echo csrf_field(); ?>
                                            

                                            <select name="status" 
                                                    class="form-select form-select-sm" 
                                                    onchange="document.getElementById('status-form-<?php echo e($company->id); ?>').submit()">
                                                
                                                <option value="pending" <?php echo e($company->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                                <option value="active" <?php echo e($company->status == 'active' ? 'selected' : ''); ?>>Active</option>
                                                <option value="inactive" <?php echo e($company->status == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                                            </select>

                                        </form>
                                    </td>
                                    
                                    <td><?php echo e($company->created_at ? $company->created_at->format('M d, Y') : 'N/A'); ?></td>
                                    
                                    <td><?php echo e($company->pan_number ?? 'N/A'); ?></td> 
                                    <td>
                                        <div class="btn-group" role="group">
                                             <a href="<?php echo e(route('super.company.show', ['id' => $company->id])); ?>" 
                                               class="action-icon-btn text-info" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                             </a>

                                             
                                             <form action="<?php echo e(route('companies.delete', $company->id)); ?>" method="POST" style="display:inline;">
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
                                        <i class="fas fa-building fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No companies found</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Showing <?php echo e($companies->firstItem() ?? 0); ?> to <?php echo e($companies->lastItem() ?? 0); ?> 
                        of <?php echo e($companies->total()); ?> entries
                    </div>
                    <div>
                        <?php echo e($companies->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* ... (Existing styles remain unchanged) ... */
    .company-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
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

    .btn-group .action-icon-btn {
        padding: 0 5px; /* Minimal horizontal padding */
        margin: 0;
    }

    .gap {
        gap: 2rem !important;
    }

    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        color: #4e73df;
        border-color: #e3e6f0;
    }

    .pagination .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
    }

    /* Style for the select dropdown to match Bootstrap theme */
    .form-select-sm {
        height: calc(1.5em + 0.5rem + 2px);
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.2rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#companiesTable tbody tr');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Status filter functionality
    document.getElementById('statusFilter').addEventListener('change', function() {
        const filterValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#companiesTable tbody tr');
        
        tableRows.forEach(row => {
            if (filterValue === '') {
                row.style.display = '';
            } else {
                // Find the select element within the row for filtering
                const statusSelect = row.querySelector('select[name="status"]');
                if (statusSelect) {
                    const statusText = statusSelect.value.toLowerCase();
                    row.style.display = statusText.includes(filterValue) ? '' : 'none';
                }
            }
        });
    });
    
    // Check for session status message (for success/info after status update)
    // You should have a way to display this in your layout or a separate alert.
    <?php if(session('success')): ?>
        // Example: alert("<?php echo e(session('success')); ?>");
    <?php endif; ?>
    <?php if(session('info')): ?>
        // Example: alert("<?php echo e(session('info')); ?>");
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/superCompanies.blade.php ENDPATH**/ ?>