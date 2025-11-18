

<style>
    /* --- Google Font --- */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

    .admin-navbar {
        background-color: white;
        padding: 0.75rem 2rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-family: 'Poppins', sans-serif;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .admin-navbar .nav-left .brand {
        color: #333;
        text-decoration: none;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .admin-navbar .nav-center {
        display: flex;
        gap: 2.5rem;
    }

    .admin-navbar .nav-center a {
        color: #555;
        text-decoration: none;
        font-size: 1rem;
        font-weight: 500;
        position: relative;
        padding-bottom: 5px;
        transition: color 0.3s ease;
    }

    .admin-navbar .nav-center a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #007bff;
        transition: width 0.3s ease;
    }

    .admin-navbar .nav-center a:hover,
    .admin-navbar .nav-center a.active {
        color: #007bff;
    }

    .admin-navbar .nav-center a:hover::after,
    .admin-navbar .nav-center a.active::after {
        width: 100%;
    }

    .admin-navbar .nav-right .profile-dropdown {
        position: relative;
        display: inline-block;
    }

    .admin-navbar .profile-avatar {
        background-color: #007bff;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        cursor: pointer;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #007bff;
    }

    .admin-navbar .dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: #fff;
        min-width: 180px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1);
        z-index: 100;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 10px;
    }

    .admin-navbar .dropdown-content a,
    .admin-navbar .dropdown-content button {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        transition: background-color 0.2s ease;
    }
    
    .admin-navbar .dropdown-content a:hover,
    .admin-navbar .dropdown-content button:hover {
        background-color: #f1f1f1;
    }

    .admin-navbar .dropdown-content form {
        margin: 0;
    }

    .admin-navbar .dropdown-content button {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        cursor: pointer;
    }

    .admin-navbar .dropdown-content .fas {
        width: 16px;
        text-align: center;
        color: #888;
    }

</style>

<nav class="admin-navbar">
    <div class="nav-left">
        <a href="<?php echo e(route('admin.index')); ?>" class="brand">AdminPanel</a>
    </div>

    <div class="nav-center">
        <a href="<?php echo e(route('admin.index')); ?>" class="<?php echo e(request()->routeIs('admin.index') ? 'active' : ''); ?>">Dashboard</a>
        <a href="<?php echo e(route('my.applicants')); ?>" class="<?php echo e(request()->routeIs('admin.applicants') ? 'active' : ''); ?>">Applications</a>
        <a href="<?php echo e(route('skills.index')); ?>" class="<?php echo e(request()->routeIs('admin.skills.index') ? 'active' : ''); ?>">Manage Skills</a>
    </div>

    <div class="nav-right">
        <div class="profile-dropdown">
            <div onclick="toggleDropdown()" class="profile-avatar">
                
                <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

            </div>
            <div id="userDropdown" class="dropdown-content">
                <a href="<?php echo e(route('profile.edit')); ?>">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById('userDropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.profile-avatar')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.style.display === 'block') {
                    openDropdown.style.display = 'none';
                }
            }
        }
    }
</script><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/layouts/adminNavbar.blade.php ENDPATH**/ ?>