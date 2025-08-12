<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Internship Nepal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* The asset() helper correctly points to your public directory, so you don't need to add 'public/' here. */
            background-image: url("{{ asset('public/images/wrk1.jpg') }}");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="relative flex flex-col md:flex-row w-full max-w-4xl m-4 bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Left Side - Image -->
        <div class="hidden md:block w-1/2">
            {{-- The asset() helper correctly points to your public directory. --}}
            <img src="{{ asset('public/images/logs.jpg') }}" alt="Team collaborating" class="w-full h-full object-cover">
        </div>

        <!-- Right Side - Form -->
        <div class="w-full md:w-1/2 p-8 sm:p-12">
            <header class="mb-4">
                <h1 class="text-2xl font-bold text-blue-600">Internship Nepal</h1>
            </header>

            <main>
                <h2 class="text-3xl font-bold text-gray-900">Sign In</h2>
                <p class="text-gray-500 mt-2 mb-8">Welcome back! Please enter your details.</p>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-green-600" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                             <x-text-input id="email" class="w-full px-4 py-3 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" type="email" name="email" :value="old('email')" placeholder="Enter your email" required autofocus autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Password -->
                    <div class="mt-6">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                         <div class="mt-1">
                            <x-text-input id="password" class="w-full px-4 py-3 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mt-6">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-900">
                                {{ __('Remember me') }}
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8">
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Log in') }}
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center text-sm text-gray-500">
                    <p>
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Sign up
                        </a>
                    </p>
                </div>
            </main>
        </div>

    </div>

</body>
</html>
