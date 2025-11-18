<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View 
    { 
        return view('auth.register');
    }



 public function createCompany(): View
    {
        return view('auth.register-company'); // You will need to create this view
    }








    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['array'], // Validate that roles are provided
            'role.*' => ['in:admin,user,superadmin'], // Ensure valid roles (admin or user)
        ]);
    
        // // Validate that only one role is selected
        // if (count($request->role) !== 1) {
        //     return redirect()->back()->withErrors(['role' => 'You must select exactly one role.']);
        // }
    
        // $role = implode(',', $request->role);
    
       $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Automatically assign the 'user' role
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect all newly registered users to the user's home page
        return redirect()->route('search.internships');
    }


 public function storeCompany(Request $request): RedirectResponse
    {
        // Define the path where company documents will be stored
        $documentPath = 'public/company_documents';

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'contact_number' => ['nullable', 'string', 'max:20'],
            // Added validation for pan_number
            'pan_number' => ['nullable', 'string', 'max:50'], 
            // Added validation for document_of_company (allowing PDF, images, etc.)
            'document_of_company' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // Max 5MB
        ]);

        $documentFileName = null;

        // Handle file upload for document_of_company
        if ($request->hasFile('document_of_company')) {
            $file = $request->file('document_of_company');
            // Generate a unique file name
            $documentFileName = time() . '_' . $file->getClientOriginalName();
            // Store the file and get the file path
            $file->storeAs($documentPath, $documentFileName);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'contact_number' => $request->contact_number,
            'pan_number' => $request->pan_number, // Store PAN number
            'document_of_company' => $documentFileName, // Store the document file name
            'role' => 'admin', // Explicitly assign the 'admin' role
            'status' => 'pending', // Set status to 'pending'
        ]);

        event(new Registered($user));

        return redirect()->route('login')->with('status', 'Company registration successful. Your account is pending approval.');
    }
}











