<nav class="sidebar">
    <!-- Logo Section -->
    <div class="logo-section">
        <h4><i class="fas fa-building me-2"></i>IMS</h4>
        <small>Internship Management</small>
    </div>
    
    <!-- Navigation Menu -->
    <ul class="nav nav-pills flex-column">
        <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('superadmin.dashboard')); ?>">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('companies')); ?>">
                <i class="fas fa-building"></i>
                Companies
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('superadmin.users.index')); ?>">
                <i class="fas fa-users"></i>
                Users
            </a>
        </li>
        
        
        
        <!-- Divider -->
     
        
        


<li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('profile.edit')); ?>">
                <i class="fas fa-edit"></i>
                Profile Edit
            </a>
        </li>
        
       <li class="nav-item">
    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <a class="nav-link" href="#" 
           onclick="event.preventDefault(); this.closest('form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </form>
</li>



    </ul>
    
    <!-- User Info Section -->
    <div class="mt-auto p-3" style="border-top: 1px solid rgba(255,255,255,0.2);">
        <div class="d-flex align-items-center">
            <i class="fas fa-user-shield fa-2x text-white me-3"></i>
            <div>
                <div class="text-white font-weight-bold">Super Admin</div>
                <small class="text-white-50">admin@ims.com</small>
            </div>
        </div>
    </div>
</nav><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/superSidebar.blade.php ENDPATH**/ ?>