<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Internship Nepal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-image: url("{{ asset('public/images/wrk1.jpg') }}");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="relative flex flex-col md:flex-row w-full max-w-5xl m-4 bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Left Side - Image -->
        <div class="hidden md:block w-1/2">
            <img src="{{ asset('public/images/logs.jpg') }}" alt="Team collaborating" class="w-full h-full object-cover">
        </div>

        <!-- Right Side - Form -->
        <div class="w-full md:w-1/2 px-8 py-6 sm:px-12 sm:py-8">
            <header class="mb-4">
                <h1 class="text-xl font-bold text-blue-600">Internship Nepal</h1>
            </header>

            <main>
                <h2 class="text-2xl font-bold text-gray-900">Create an account</h2>
                <p class="text-sm text-gray-500 mt-2 mb-6">Sign up for a new account.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <div class="mt-1">
                             <x-text-input id="name" class="w-full px-4 py-2 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm" type="text" name="name" :value="old('name')" placeholder="Enter your full name" required autofocus autocomplete="name" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Email Address -->
                    <div class="mt-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                             <x-text-input id="email" class="w-full px-4 py-2 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm" type="email" name="email" :value="old('email')" placeholder="Enter your email" required autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                         <div class="mt-1">
                            <x-text-input id="password" class="w-full px-4 py-2 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm" type="password" name="password" placeholder="Enter a password" required autocomplete="new-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                         <div class="mt-1">
                            <x-text-input id="password_confirmation" class="w-full px-4 py-2 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm" type="password" name="password_confirmation" placeholder="Confirm your password" required autocomplete="new-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Role Selection -->
                    {{-- <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Select Role</label>
                        <div class="mt-2 flex items-center space-x-4">
                            <div class="flex items-center">
                                <input id="roleUser" type="radio" value="user" name="role" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" checked>
                                <label for="roleUser" class="ml-2 block text-sm text-gray-900">User</label>
                            </div>
                            <div class="flex items-center">
                                <input id="roleAdmin" type="radio" value="admin" name="role" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <label for="roleAdmin" class="ml-2 block text-sm text-gray-900">Admin</label>
                            </div>
                        </div>
                         <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-600 text-sm" />
                    </div> --}}


                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Register') }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center text-sm text-gray-500">
                    <p>
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Sign in
                        </a>
                    </p>
                </div>

                <div class="mt-4 text-center text-sm text-gray-500">
                    <p>
                        <a href="{{ route('company.register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Register as Company
                        </a>
                    </p>
                </div>
            </main>
        </div>

    </div>

</body>
</html>
