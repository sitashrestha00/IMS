<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     if (auth()->user()->role === 'admin') {
    //         return redirect()->route('admin.index');
    //     } else {
    //         return redirect()->route('search.internships');
    //     }
    // }
// public function store(LoginRequest $request): RedirectResponse
// {
//     $request->authenticate();

//     $request->session()->regenerate();

//     if (auth()->user()->role === 'admin') {
//         return redirect()->route('admin.index');
//     } elseif (auth()->user()->role === 'superadmin') {
//         return redirect()->route('superadmin.dashboard');
//     } else {
//         return redirect()->route('search.internships');
//     }
// }
    

public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Authenticate the user credentials
        $request->authenticate();

        // 2. Retrieve the authenticated user instance
        $user = auth()->user();

        // 3. Custom Check for Company (Admin) Pending Status
        if ($user->role === 'admin' && $user->status === 'pending') {
            // Log the user out immediately
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            // Redirect back to login with a specific error message under the 'email' field
            return redirect('/login')->withErrors([
                'email' => 'Your Registration is Pending. Please check back later.',
            ]);
        }
        
        // 4. Regenerate session and handle successful login redirect (for active users)
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        } elseif ($user->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        } else {
            // Default users
            return redirect()->route('search.internships');
        }
    }



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
