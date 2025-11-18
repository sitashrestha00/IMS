<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Internship Nepal</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for better theme matching */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #111827;
        }
        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url("<?php echo e(asset('public/images/wrk1.jpg')); ?>");
            background-size: cover;
            background-position: center;
            color: #FFFFFF;
        }
        .btn-register, .search-button {
            background-color: #3B82F6;
            color: #FFFFFF;
        }
        .btn-register:hover, .search-button:hover {
            background-color: #2563EB;
        }
        .search-bar-container {
            background-color: #FFFFFF;
            color: #000000;
        }
        .popular-searches a {
            border: 1px solid #4B5563;
            transition: background-color 0.3s, color 0.3s;
        }
        .popular-searches a:hover {
            background-color: #4B5563;
            color: #FFFFFF;
        }
        /* Basic pagination styling to match the dark theme */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
        }
        .pagination li a, .pagination li span {
            color: #d1d5db;
            background-color: #374151;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 0.375rem;
            transition: background-color 0.3s;
        }
        .pagination li a:hover {
            background-color: #4b5563;
        }
        .pagination li.active span {
            background-color: #3B82F6;
            color: #ffffff;
            border-color: #3B82F6;
        }
        .pagination li.disabled span {
            background-color: #1f2937;
            color: #6b7280;
        }
    </style>
</head>

<body class="antialiased">
    <div class="relative w-full">

        <div class="hero-section">
            <header>
                <nav class="mx-auto flex max-w-7xl items-center justify-between p-8 lg:px-8" aria-label="Global">
                    <div class="flex lg:flex-1">
                        <a href="/" class="-m-1.5 p-1.5 text-2xl font-bold text-white">
                            <span class="text-blue-500">Internship</span> Nepal
                        </a>
                    </div>
                    <div class="hidden lg:flex lg:gap-x-8">
                        <a href="<?php echo e(url('/')); ?>" class="text-base font-semibold leading-6 text-gray-300 hover:text-white">Home</a>
                        <a href="<?php echo e(url('/search-internships')); ?>" class="text-base font-semibold leading-6 text-gray-300 hover:text-white">Internships</a>
                        <a href="<?php echo e(route('about.view')); ?>" class="text-base font-semibold leading-6 text-gray-300 hover:text-white">About us</a>
                        <a href="<?php echo e(route('contact.view')); ?>" class="text-base font-semibold leading-6 text-gray-300 hover:text-white">Contact Us</a>
                    </div>
                    <div class="flex flex-1 justify-end items-center gap-x-4">
                        <?php if(Route::has('login')): ?>
                            <?php if(auth()->guard()->check()): ?>
                                <?php if(auth()->user()->role == 'admin'): ?>
                                    <a href="<?php echo e(route('admin.index')); ?>" class="rounded-md px-3 py-2 text-base font-medium text-white transition hover:text-gray-300">
                                        Dashboard
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(url('/search-internships')); ?>" class="rounded-md px-3 py-2 text-base font-medium text-white transition hover:text-gray-300">
                                        Dashboard
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="hidden sm:block rounded-md px-3 py-2 text-base font-medium text-white transition hover:text-gray-300">
                                    Log in
                                </a>
                                <?php if(Route::has('register')): ?>
                                    <a href="<?php echo e(route('register')); ?>" class="rounded-md px-3.5 py-2.5 text-base font-semibold btn-register shadow-sm transition">
                                        Register
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </nav>
            </header>

            <main class="py-24 sm:py-32">
                <div class="mx-auto max-w-4xl text-center px-6 lg:px-8">
                    <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                        Join the most popular internship and companies.
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-gray-300">
                        We've helped over 2,500 freshers to get into the most popular internships.
                    </p>

                    <div class="mt-10 flex items-center justify-center gap-x-6">
                        <div class="w-full max-w-3xl">
                            <form action="<?php echo e(url('/')); ?>" method="GET" class="flex items-center rounded-full p-2 search-bar-container shadow-lg">
                                <div class="flex items-center pl-3 shrink-0">
                                    <a href="<?php echo e(url('/search-internships')); ?>" class="text-gray-500 hover:text-gray-700">All Internships</a>
                                        
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 ml-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                    <div class="h-6 border-l border-gray-300 mx-4"></div>
                                </div>
                                <input name="query" type="text" class="w-full bg-transparent focus:outline-none text-gray-700" placeholder="Enter the title, keywords or phrase" value="<?php echo e(request('query')); ?>">
                                <button type="submit" class="p-3 rounded-full search-button text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                   <div class="mt-8 flex flex-wrap items-center justify-center gap-2 sm:gap-4">
    <span class="text-sm font-medium text-gray-300">Popular Searches:</span>
    
    <?php $__currentLoopData = $popularSearches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(url('/?query=' . urlencode($term))); ?>" class="text-sm text-gray-300 rounded-full px-3 py-1 border popular-searches"><?php echo e(ucwords($term)); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>
                </div>
            </main>
        </div>

        <div id="internship-listings" class="bg-gray-500 py-3">
            <div class="mx-auto max-w-screen-2xl px-6 lg:px-8">
                
                <?php if(request()->has('query') && request('query') != ''): ?>
                    <h2 class="text-center text-4xl font-extrabold text-white mb-10">Search Results</h2>
                <?php else: ?>
                    <h2 class="text-center text-4xl font-extrabold text-white mb-10">Featured Internships</h2>
                <?php endif; ?>
                
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php $__empty_1 = true; $__currentLoopData = $internships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $internship): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200 overflow-hidden">
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 leading-tight"><?php echo e($internship->title); ?></h3>
                                <p class="mt-2 text-sm text-gray-600 font-medium"><?php echo e($internship->company_name); ?></p>
                                
                                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                                    <span class="bg-blue-100 text-blue-800 font-semibold px-2 py-1 rounded-full"><?php echo e($internship->location); ?></span>
                                    <span class="bg-gray-200 text-gray-700 font-medium px-2 py-1 rounded-full"><?php echo e($internship->work_type); ?></span>
                                    <span class="bg-gray-200 text-gray-700 font-medium px-2 py-1 rounded-full"><?php echo e($internship->job_type); ?></span>
                                </div>
                                
                                <div class="mt-4 text-xs text-gray-500 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="font-semibold text-gray-700">Apply Before:</span> <?php echo e(\Carbon\Carbon::parse($internship->deadline)->format('d M, Y')); ?>

                                </div>
                            </div>
                            
                            <div class="p-6 bg-gray-50 border-t border-gray-200">
                                <?php if(auth()->guard()->guest()): ?>
                                    <a href="<?php echo e(route('login')); ?>" class="block text-center bg-black text-white font-bold py-3 rounded-lg hover:bg-blue-600 transition-colors duration-300">
                                        View Details
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('internship.more', $internship->id)); ?>" class="block text-center bg-black text-white font-bold py-3 rounded-lg hover:bg-blue-600 transition-colors duration-300">
                                        View Details
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center col-span-full py-16">
                            <h3 class="text-3xl font-bold text-gray-100">No Internships Found 😔</h3>
                            <p class="text-lg text-gray-300 mt-4">Try a different search term or check back later.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-8">
                    <?php echo e($internships->links('pagination::tailwind')); ?>

                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            // #### MODIFICATION: The IF condition is now updated ####
            // It now checks for a search query OR a page number.
            if ((urlParams.has('query') && urlParams.get('query') !== '') || urlParams.has('page')) {
                const listingsSection = document.getElementById('internship-listings');
                if (listingsSection) {
                    listingsSection.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\ACER-SITA\Desktop\ims\resources\views/welcome.blade.php ENDPATH**/ ?>