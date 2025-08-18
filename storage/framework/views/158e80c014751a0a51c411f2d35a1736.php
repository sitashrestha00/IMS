<header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <div class="flex items-center space-x-8">
                <a href="<?php echo e(route('dashboard')); ?>" class="text-2xl font-bold text-indigo-600">Internship Nepal</a>
            </div>

            <div class="hidden md:block flex-1 max-w-md mx-4">
                <form class="relative" action="<?php echo e(route('dashboard')); ?>" method="GET">
                    <input name="query" class="w-full pl-10 pr-4 py-2 border rounded-full text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="search" placeholder="Search for internships...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </form>
            </div>

            <div class="flex items-center space-x-4">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->role === 'user'): ?>
                        <a href="<?php echo e(route('applications.my')); ?>" class="hidden md:flex px-3 py-2 rounded-md text-sm font-medium text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:bg-blue-600">My Applications</a>
                        
                        
                        <a href="<?php echo e(route('user.skills.index')); ?>" class="hidden md:flex px-3 py-2 rounded-md text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 focus:outline-none focus:bg-gray-300">My Skills</a>
                        
                        <a href="<?php echo e(route('search.internships', ['saved' => 'true'])); ?>" class="hidden md:flex relative flex-shrink-0 bg-gray-100 p-2 rounded-full text-gray-600 hover:bg-gray-200 transition-colors">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            <?php if(isset($savedInternshipsCount) && $savedInternshipsCount > 0): ?>
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center h-5 w-5 text-[0.8rem] text-white bg-blue-500 rounded-full transform translate-x-1/2 -translate-y-1/2">
                                <?php echo e($savedInternshipsCount); ?>

                            </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <?php if(Auth::user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="hidden md:flex px-3 py-2 rounded-md text-sm font-medium text-white bg-green-500 hover:bg-green-600 focus:outline-none focus:bg-green-600">Admin Dashboard</a>
                        
                        
                        <a href="<?php echo e(route('admin.skills.index')); ?>" class="hidden md:flex px-3 py-2 rounded-md text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 focus:outline-none focus:bg-gray-300">Manage Skills</a>
                    <?php endif; ?>

                    <div class="relative">
                        <button onclick="toggleDropdown()" id="user-menu-button" class="flex text-sm bg-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" aria-expanded="false" aria-haspopup="true">
                            <span class="sr-only">Open user menu</span>
                            <div class="h-8 w-8 rounded-full flex items-center justify-center text-gray-600">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </button>
    
                        <div id="userDropdown" class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none transition ease-out duration-100 transform opacity-0 scale-95" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button">
                            <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                <p class="font-semibold"><?php echo e(Auth::user()->name); ?></p>
                                <p class="text-xs text-gray-500 truncate"><?php echo e(Auth::user()->email); ?></p>
                            </div>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Your Profile</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" role="none">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Sign out</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-indigo-600">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="px-3 py-2 rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
    
<script>
    /**
     * Toggles the visibility of the user profile dropdown menu with a smooth animation.
     */
    function toggleDropdown() {
        const dropdown = document.getElementById("userDropdown");
        if (!dropdown) return;
        const isHidden = dropdown.classList.contains('hidden');

        if (isHidden) {
            // Show the dropdown
            dropdown.classList.remove('hidden');
            setTimeout(() => {
                dropdown.classList.remove('opacity-0', 'scale-95');
                dropdown.classList.add('opacity-100', 'scale-100');
            }, 10);
        } else {
            // Hide the dropdown
            dropdown.classList.remove('opacity-100', 'scale-100');
            dropdown.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                dropdown.classList.add('hidden');
            }, 100);
        }
    }

    /**
     * Closes the dropdown menu if a click is detected outside of it.
     */
    window.addEventListener('click', function(event) {
        const dropdown = document.getElementById("userDropdown");
        const dropdownButton = document.getElementById("user-menu-button");

        if (dropdown && !dropdown.classList.contains('hidden') && dropdownButton && !dropdown.contains(event.target) && !dropdownButton.contains(event.target)) {
            toggleDropdown();
        }
    });
</script><?php /**PATH D:\Docs-backup\ims\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>