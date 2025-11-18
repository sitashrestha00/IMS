

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h4 class="mb-0">Users Management</h4>
        </div>
    </div>
</div>

<!-- Statistics Cards (Adapted for Users) -->
<div class="row mb-0">
    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card primary">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Users
                    </div>
                    
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalUsers ?? 0); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-users fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card success">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Active Users
                    </div>
                    
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($activeUsers ?? 0); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-0">
        <div class="stats-card danger">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Inactive Users
                    </div>
                    
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($inactiveUsers ?? 0); ?></div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-ban fa-2x text-danger"></i>
                </div>
            </div>
        </div>
    </div>

   
</div>

<!-- Users Table -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>All Users (Students/Job Seekers)
                </h6>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Search users..." style="width: 250px;">
                    <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="usersTable">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                
                                <th>Status</th>
                                <th>Registered Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr data-status="<?php echo e($user->status); ?>">
                                    <td><?php echo e($users->firstItem() + $index); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div class=""><?php echo e($user->name); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo e($user->email); ?></td>
                                    
                                    
                                    
                                    <td>
                                        <form method="POST" action="<?php echo e(route('superadmin.users.toggle-status', $user->id)); ?>" id="user-status-form-<?php echo e($user->id); ?>">
                                            <?php echo csrf_field(); ?>

                                            <select name="status" 
                                                    class="form-select form-select-sm" 
                                                    onchange="document.getElementById('user-status-form-<?php echo e($user->id); ?>').submit()">
                                                
                                                <option value="active" <?php echo e($user->status == 'active' ? 'selected' : ''); ?>>Active</option>
                                                <option value="inactive" <?php echo e($user->status == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                                                <option value="pending" <?php echo e($user->status == 'pending' ? 'selected' : ''); ?> disabled>Pending</option>
                                            </select>

                                        </form>
                                    </td>
                                    
                                    <td><?php echo e($user->created_at ? $user->created_at->format('M d, Y') : 'N/A'); ?></td>
                                    
                                    <td>
                                        <div class="btn-group" role="group">
                                            
                                            <a href="<?php echo e(route('superadmin.users.show', ['id' => $user->id])); ?>" 
                                                class="action-icon-btn text-info" 
                                                title="View User Details">
                                                <i class="fas fa-user-circle"></i>
                                            </a>

                                            
                                            <form action="<?php echo e(route('superadmin.users.delete', $user->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?> 
                                                <button type="submit" class="action-icon-btn text-danger border-0 bg-transparent" title="Delete User" onclick="return confirm('Are you sure you want to delete this user?');">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-users-slash fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No regular users found.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Showing <?php echo e($users->firstItem() ?? 0); ?> to <?php echo e($users->lastItem() ?? 0); ?> 
                        of <?php echo e($users->total()); ?> entries
                    </div>
                    <div>
                        
                        <?php echo e($users->appends(request()->query())->links()); ?> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* User avatar placeholder style */
    .company-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #11c1d7 0%, #3e8d98 100%);
        border-radius: 50%; /* Changed to circle for user avatar */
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
        padding: 0 5px;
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
    // Search functionality (retains client-side search for currently loaded page)
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#usersTable tbody tr');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // --- Server-Side Status Filter Functionality ---
    document.getElementById('statusFilter').addEventListener('change', function() {
        const status = this.value;
        let url = new URL(window.location.href);

        // Update or remove the 'status' query parameter
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        
        // Remove the 'page' parameter so filtering starts from page 1
        url.searchParams.delete('page');

        // Navigate to the new URL
        window.location.href = url.toString();
    });

    // Set the selected value on load based on URL query parameter
    (function() {
        const urlParams = new URLSearchParams(window.location.search);
        const statusParam = urlParams.get('status');
        const statusFilter = document.getElementById('statusFilter');
        
        if (statusParam && statusFilter) {
            statusFilter.value = statusParam;
        }
    })();
    
    // Check for session status message 
    <?php if(session('success')): ?>
        // Assume you have a mechanism to show success messages
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.superMain', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/superUsers.blade.php ENDPATH**/ ?>