<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    // public function __construct()
    // {
    //     // $this->middleware('auth');
    //     // You can add role-based middleware here
    //     // $this->middleware('role:super_admin');
    // }

    /**
     * Show the super admin dashboard.
     */
  public function dashboard()
{
    // Get dashboard statistics
    $totalCompanies = User::where('role', 'admin')->count(); // Count only users with 'admin' role
    $totalUsers = User::where('role', 'user')->count();
    $activePosts = Internship::count(); // Count active internships
    $totalApplications = Application::count(); // Replace with your application model and conditions if needed

    // Get recent activities (you can customize this based on your needs)
    // $recentActivities = $this->getRecentActivities();

    return view('layouts.superDashboard', compact(
        'totalCompanies',
        'totalUsers',
        'activePosts',
        'totalApplications',
        // 'recentActivities'
    ));
}

    public function companies()
    {
        // Get all users with 'admin' role (companies)
        $companies = User::where('role', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate statistics
        $totalCompanies = User::where('role', 'admin')->count();
        $activeCompanies = User::where('role', 'admin')
            ->where('status', 'active')
            ->count();
        $pendingCompanies = User::where('role', 'admin')
            ->where('status', 'pending')
            ->count();
        $inactiveCompanies = User::where('role', 'admin')
            ->where('status', 'inactive')
            ->count();

        return view('layouts.superCompanies', compact(
            'companies',
            'totalCompanies',
            'activeCompanies',
            'pendingCompanies',
            'inactiveCompanies'
        ));
    }

 public function showCompany($id)
    {
        // Get company details
        $company = User::where('role', 'admin')->findOrFail($id);
        
        // Define the ID for use in the view (which you might have used as $user_id)
        $user_id = $id; 
        
        // Get company's internship posts
        // FIX: Use withCount('applications') to eagerly load the application count for each internship
        $internships = Internship::where('admin_id', $id)
            ->withCount('applications') // <--- THIS LINE IS THE FIX
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get statistics for this company
        // FIX 2: Change 'user_id' to 'admin_id'
        $totalInternships = Internship::where('admin_id', $id)->count();

        // New: Calculate active internships count
        // $activeInternships = Internship::where('admin_id', $id)
        //     ->where('status', 'active') // Assuming 'active' status means active internship
        //     ->count();
        
        // FIX 3: Change 'user_id' to 'admin_id' inside the closure
        $totalApplications = Application::whereHas('internship', function($query) use ($id) {
            $query->where('admin_id', $id);
        })->count();
        
        return view('layouts.superCompanyDetails', compact(
            'company',
            'internships',
            'totalInternships',
             // Passed active internships to the view
            'totalApplications',
            'user_id' // Still passing $user_id to satisfy the Blade view if needed elsewhere
        ));
    }

    public function viewPostDetails($id)
    {
        $internship = Internship::with([
                // Eager load applications and the user who applied for each application
                'applications' => function($query) {
                    $query->with('user');
                }
            ])
            ->findOrFail($id);
        
        // Determine the company admin ID from the internship post
        $companyAdminId = $internship->admin_id;

        // Fetch the company name for the breadcrumb/context
        $company = User::find($companyAdminId);

        return view('layouts.superInternshipDetails', compact('internship', 'company'));
    }





public function deleteCompany($id)
    {
        $company = User::where('role', 'admin')->findOrFail($id);
        $company->delete();

        return redirect()->back()->with('success', 'Company deleted successfully');
    }

    /**
     * Toggle company status
     */
    // public function toggleCompanyStatus($id)
    // {
    //     $company = User::where('role', 'admin')->findOrFail($id);
        
    //     $company->status = $company->status === 'active' ? 'inactive' : 'active';
    //     $company->save();

    //     return redirect()->back()->with('success', 'Company status updated successfully');
    // }

public function toggleCompanyStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:active,inactive,pending',
    ]);

    $company = User::where('role', 'admin')->findOrFail($id);
    
    // Check if the status is actually changing to prevent unnecessary updates
    if ($company->status !== $request->status) {
        $company->status = $request->status;
        $company->save();

        // Optional: Add a success message
        return redirect()->back()->with('success', "Status for company '{$company->name}' updated to '{$request->status}'.");
    }

    return redirect()->back()->with('info', "Company status remains '{$company->status}'.");
}



    //     // Recent users
    //     $recentUsers = User::latest()->take(3)->get();
    //     foreach ($recentUsers as $user) {
    //         $activities[] = [
    //             'title' => 'New User Registered',
    //             'description' => "User '{$user->name}' has joined the platform",
    //             'time' => $user->created_at->diffForHumans(),
    //             'type' => 'user'
    //         ];
    //     }

    //     // Recent posts
    //     $recentPosts = Post::latest()->take(2)->get();
    //     foreach ($recentPosts as $post) {
    //         $activities[] = [
    //             'title' => 'New Post Created',
    //             'description' => "Post '{$post->title}' has been published",
    //             'time' => $post->created_at->diffForHumans(),
    //             'type' => 'post'
    //         ];
    //     }

    //     // Sort activities by time and take latest 8
    //     usort($activities, function($a, $b) {
    //         return strcmp($b['time'], $a['time']);
    //     });

    //     return array_slice($activities, 0, 8);
    // }
public function remove(Request $request, $id)
{
    // Find the internship by its ID
    $internship = Internship::findOrFail($id);

    // Authorization Check: Only allow deletion if the user is an 'admin' 
    // or 'superadmin'. We removed the ownership check for admins.
    if (!in_array(auth()->user()->role, ['admin', 'superadmin'])) {
        abort(403, 'Unauthorized action.');
    }

    // Delete the internship
    $internship->delete();

    // Redirect the user back to the page they came from (the current page)
    return redirect()->back()->with('success', 'Internship post deleted successfully.');
}
   

   
public function users()
{
    $allUsers = User::where('role', 'user')->orderBy('created_at', 'desc');
           

    $totalUsers = User::where('role', 'user')->count();
    $activeUsers  = User::where('role', 'user')->where('status', 'active')
            ->count();
    $inactiveUsers = User::where('role', 'user')
            ->where('status', 'inactive')
            ->count();
    // For users, we typically don't have 'pending' status, but we count it if the enum allows.
    // Assuming users don't have 'pending' status unless manually set, we skip pendingUsers stat here.

    $users = $allUsers->paginate(15); // Adjust pagination limit as needed

    return view('layouts.superUsers', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers'));
}
    

public function toggleUserStatus(Request $request, $id): RedirectResponse
    {
        // 1. Validate the incoming status value
        $request->validate([
            'status' => 'required|in:active,inactive', // Regular users only toggle between active/inactive
        ]);

        // 2. Find the user and ensure they are a regular user ('user' role)
        $user = User::where('role', 'user')->findOrFail($id);

        // 3. Update the status
        if ($user->status !== $request->status) {
            $user->status = $request->status;
            $user->save();

            $message = "Status for user '{$user->name}' updated to '{$request->status}'.";
            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->with('info', "User status remains '{$user->status}'.");
    }


public function deleteUser($id): RedirectResponse
    {
        // 1. Find the user and ensure they are a regular user ('user' role)
        // This prevents accidentally deleting an admin or superadmin via this route.
        $user = User::where('role', 'user')->findOrFail($id);
        
        $userName = $user->name;

        // 2. Delete the user
        $user->delete();

        // 3. Redirect back to the users listing page
         return redirect()->back()->with('success', "User '{$userName}' successfully deleted.");
    }



public function showUser($id): View
{
    // Find the user and constrain the result to only regular users
    $user = User::where('role', 'user')
                // Load the 'skills' relationship
                ->with('skills') 
                ->findOrFail($id);
    
    // Pass the user data to the view.
    return view('layouts.user-details', compact('user'));
}
    }





   
