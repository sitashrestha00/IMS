<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Internship;
use App\Models\Application;
use App\Models\Category;
use App\Models\Skill;
use App\Services\PopularSearchService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB; 
use Illuminate\Pagination\LengthAwarePaginator;


class InternshipController extends Controller
{
    // protected function checkRole($role)
    // {
    //     if (!Auth::check() || Auth::user()->role !== $role) {
    //         abort(403, 'Unauthorized action.');
    //     }
    // }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function services()
    {
        return view('services');
    }


    public function community()
    {
        return view('community');
    }

    public function view()
    {
        return view('form');
    }

    public function home()
    {
        return view('home');
    }

    

 // In App/Http/Controllers/InternshipController.php

 protected $popularSearchService;
 protected $internshipMatchingService;

    // Make sure you have the constructor to inject the service
    public function __construct(PopularSearchService $popularSearchService)
    {
        $this->popularSearchService = $popularSearchService;
    }

public function showSkillBasedInternships()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Use the dedicated service to get the recommended internships
        $recommendedInternships = $this->internshipMatchingService->getRecommendedInternships($user);
        
        // You'll need to define these variables for the blade file to work
        $savedInternshipIds = Auth::check() ? Auth::user()->savedInternships()->pluck('internships.id')->toArray() : [];
        $savedInternshipsCount = Auth::check() ? Auth::user()->savedInternships()->count() : 0;
        $jobTypes = Internship::select('job_type')->distinct()->pluck('job_type');
        $workTypes = Internship::select('work_type')->distinct()->pluck('work_type');

        return view('internships', [ // Change this view name to match your file
            'internships' => $recommendedInternships,
            'savedInternshipIds' => $savedInternshipIds,
            'savedInternshipsCount' => $savedInternshipsCount,
            'jobTypes' => $jobTypes,
            'workTypes' => $workTypes, 
        ]);
    }










    public function showWelcome(Request $request)
    {
        // Log the search if a query exists
        if ($request->filled('query')) {
            $this->popularSearchService->logSearch($request->input('query'));
            
            $query = Internship::query();
            $searchTerm = '%' . $request->input('query') . '%';
            $query->where(function($subQuery) use ($searchTerm) {
                $subQuery->where('title', 'like', $searchTerm)
                         ->orWhere('company_name', 'like', $searchTerm)
                         ->orWhere('short_description', 'like', $searchTerm);
            });
            $internships = $query->orderBy('created_at', 'desc')->paginate(8)->appends($request->all());

        } else {
            // Otherwise, get the latest internships
            $internships = Internship::latest()->paginate(8);
        }

        // --- THIS IS THE FIX ---
        // Fetch the popular searches from our service
        $popularSearches = $this->popularSearchService->getPopularSearches();

        // Pass BOTH variables to the view
        return view('welcome', [
            'internships' => $internships,
            'popularSearches' => $popularSearches
        ]);
    }


    //
    // public function create()
    // {
    //     $categories = Internship::all(); // Adjust the model name to your actual category model
    //     return view('admin.form', compact('categories'));
    // }
   public function create()
    {
       
    $skills = Skill::all(); // Fetch all skills from the database
        return view('admin.form', compact('skills'));
    }

   public function showRecommendedInternships(Request $request)
    {
        $jobTypes = Internship::select('job_type')->distinct()->pluck('job_type');
        $workTypes = Internship::select('work_type')->distinct()->pluck('work_type');

        $query = Internship::query();

        // Check if the request includes a 'saved' query parameter
        if ($request->filled('saved')) {
            if (Auth::check()) {
                $savedInternshipIds = Auth::user()->savedInternships()->pluck('internships.id');
                $query->whereIn('id', $savedInternshipIds);
            } else {
                return redirect()->route('login');
            }
        }

    $query = Internship::query();

    // Check if the request includes a 'saved' query parameter
    if ($request->filled('saved')) {
        if (Auth::check()) {
            $savedInternshipIds = Auth::user()->savedInternships()->pluck('internships.id');
            $query->whereIn('id', $savedInternshipIds);
        } else {
            // Redirect unauthenticated users to the login page
            return redirect()->route('login');
        }
    }
    
    // Existing functionality for other filters
    $query->when($request->filled('job_types'), function ($q) use ($request) {
        return $q->whereIn('job_type', $request->job_types);
    });

    $query->when($request->filled('work_types'), function ($q) use ($request) {
        return $q->whereIn('work_type', $request->work_types);
    });
    
    $sortBy = $request->input('sort_by', 'latest');

    match ($sortBy) {
        'oldest' => $query->orderBy('created_at', 'asc'),
        'deadline' => $query->orderBy('deadline', 'asc'),
        default => $query->orderBy('created_at', 'desc'),
    };

    $internships = $query->paginate(9);

    // This line is required for the view to know which internships are saved
    $savedInternshipIds = Auth::check() ? Auth::user()->savedInternships()->pluck('internships.id')->toArray() : [];
    $savedInternshipsCount = Auth::check() ? Auth::user()->savedInternships()->count() : 0;
    return view('internships', [
        'internships' => $internships,
        'jobTypes' => $jobTypes,
        'workTypes' => $workTypes,
        'savedInternshipIds' => $savedInternshipIds,
        'savedInternshipsCount' => $savedInternshipsCount // This must be passed
    ]);
}

    public function recommended(Request $request)
    {
        // Start a query on the Internship model
        $query = Internship::with('skills');

        // Apply sorting based on the 'sort_by' query parameter
        if ($request->query('sort_by') === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            // Default to 'latest'
            $query->orderBy('created_at', 'desc');
        }

        // Apply filter for job types if present
        if ($request->filled('job_types')) {
            $query->whereIn('job_type', $request->job_types);
        }

        // Apply filter for work types if present
        if ($request->filled('work_types')) {
            $query->whereIn('work_type', $request->work_types);
        }

        // Paginate the results with 12 items per page
        $internships = $query->paginate(12);

        // Get the list of saved internship IDs for the current user, if logged in
        $savedInternshipIds = Auth::check() ? Auth::user()->savedInternships()->pluck('internship_id')->toArray() : [];

        // Return the view with the data
        return view('internships', compact('internships', 'savedInternshipIds'));
    }





//Using Merge Sort algorithm to show matching skill
     public function skillBasedMatches(Request $request)
    {
        $user = Auth::user();

        // If the user is not logged in or has no skills, return an empty paginator
        if (!$user || $user->skills->isEmpty()) {
            $internships = new LengthAwarePaginator([], 0, 12, 1, ['path' => $request->url()]);
            $savedInternshipIds = [];
            return view('internships', compact('internships', 'savedInternshipIds'));
        }

        // Get the IDs of the user's skills
        $userSkillIds = $user->skills->pluck('id')->toArray();

        // Start a query on the Internship model
        $query = Internship::whereHas('skills', function ($query) use ($userSkillIds) {
            $query->whereIn('skills.id', $userSkillIds);
        })->with('skills');

        // Apply Merge sorting algorithm to show based on the 'sort_by' query parameter
        if ($request->query('sort_by') === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            // Default to 'latest'
            $query->orderBy('created_at', 'desc');
        }

        // Apply filter for job types if present
        if ($request->filled('job_types')) {
            $query->whereIn('job_type', $request->job_types);
        }

        // Apply filter for work types if present
        if ($request->filled('work_types')) {
            $query->whereIn('work_type', $request->work_types);
        }

        $internships = $query->paginate(12);
        
        // Get the list of saved internship IDs for the current user, if logged in
        $savedInternshipIds = Auth::check() ? Auth::user()->savedInternships()->pluck('internship_id')->toArray() : [];

        return view('internships', compact('internships', 'savedInternshipIds'));
    }

















   
public function toggleSave(Internship $internship)
{
    $user = Auth::user();
    // toggle() attaches if not attached, and detaches if attached.
    $result = $user->savedInternships()->toggle($internship->id);

    // Check the 'attached' array to see if the record was just added.
    $isSaved = count($result['attached']) > 0;

    return response()->json([
        'status' => $isSaved ? 'saved' : 'unsaved',
        'is_saved' => $isSaved,
    ]);
}



    //FILTER THE INTERNSHIPS BY USERS    

    // public function filter(Request $request)
    // {
    //     // Fetch filter options dynamically from the database
    //     $locations = Internship::select('location')->distinct()->pluck('location');
    //     $workTypes = Internship::select('work_type')->distinct()->pluck('work_type');
    //     $jobTypes = Internship::select('job_type')->distinct()->pluck('job_type');

    //     // Apply filters based on user input
    //     $query = Internship::query();

    //     if ($request->filled('location')) {
    //         $query->where('location', $request->location);
    //     }

    //     if ($request->filled('work_type')) {
    //         $query->where('work_type', $request->work_type);
    //     }

    //     if ($request->filled('job_type')) {
    //         $query->where('job_type', $request->job_type);
    //     }

    //     // Fetch internships based on filters
    //     $internships = $query->get();

    //     // Pass internships and filter options to the view
    //     return view('internships', [
    //         'internships' => $internships,
    //         'locations' => $locations,
    //         'workTypes' => $workTypes,
    //         'jobTypes' => $jobTypes
    //     ]);
    // }


    //VIEW INTERNSHIP DETAIL BY USERS
   
        public function internshipMore($id)
    {
        $internship = Internship::findOrFail($id);

        // Find similar internships based on company name and title
        $similarInternships = Internship::where('id', '!=', $id)
            ->where(function ($query) use ($internship) {
                $query->where('company_name', $internship->company_name)
                    ->orWhere('title', 'like', '%' . $internship->title . '%');
            })
            ->limit(5)  // Limit the number of recommendations
            ->get();

        $hasApplied = false; // Default to false
        
        // Check if a user is authenticated
        if (Auth::check()) {
            $userId = Auth::id();
            // Check if an application exists for this user and internship
            $hasApplied = Application::where('user_id', $userId)
                                     ->where('internship_id', $internship->id)
                                     ->exists();
        }

        // Pass all the necessary data to the view
        return view('details', compact('internship', 'similarInternships', 'hasApplied'));
    }
    

    // VIEW INTERNSHIP DETAIL BY ADMIN
    public function internshipDetail($id)
    {
        // Fetch the internship by ID
        $internship = Internship::findOrFail($id);

        // Pass the internship data to the view
        return view('admin.detailed', compact('internship'));
    }

    // STORE INTERNSHIPS
    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
        // Validate the request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'short_description' => 'required|string|max:500',
            'deadline' => 'required|date',
            'location' => 'required|string|max:255',
            'work_type' => 'required|in:Remote,Onsite',
            'job_type' => 'required|in:Full Time,Part Time',
            'duration' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'job_description' => 'required|string',
            'responsibilities' => 'required|string',
            'skills' => 'required|array', // New validation rule for skills
            'skills.*' => 'exists:skills,id',
            // 'category' => 'string',
        ]);

        // Create and store the internship
        $internship = Internship::create([
                'admin_id' => Auth::id(),  // Assuming the authenticated user is an admin
                'title' => $validatedData['title'],
                'company_name' => $validatedData['company_name'],
                'email' => $validatedData['email'],
                'short_description' => $validatedData['short_description'],
                'deadline' => $validatedData['deadline'],
                'location' => $validatedData['location'],
                'work_type' => $validatedData['work_type'],
                'job_type' => $validatedData['job_type'],
                'duration' => $validatedData['duration'],
                'salary' => $validatedData['salary'],
                'job_description' => $validatedData['job_description'],
                'responsibilities' => $validatedData['responsibilities'],
            ]);

            // Sync the selected skills with the newly created internship
            $internship->skills()->sync($validatedData['skills']);
        });
    
        // Redirect or return a response
        return redirect()->route('admin.index')->with('success', 'Internship created successfully!');
    }

    // EDIT INTERNSHIP
     public function edit($id)
    {
        // Fetch the internship by ID and eager load its skills
        $internship = Internship::with('skills')->findOrFail($id);
        
        // Fetch all available skills from the database
        $skills = Skill::all();

        // Pass both the internship and skills data to the edit form view
        return view('admin.edit', compact('internship', 'skills'));
    }

    //UPDATE INTERNSHIPS
    public function update(Request $request, $id)
    {
        // Validate the form inputs
       $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'company_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'short_description' => 'required|string',
        'deadline' => 'required|date',
        'location' => 'required|string|max:255',
        'work_type' => 'required|string|in:Remote,Onsite',
        'job_type' => 'required|string|in:Full Time,Part Time',
        'duration' => 'required|string|max:100',
        'salary' => 'nullable|string|max:100',
        'job_description' => 'required|string',
        'responsibilities' => 'required|string',
        'skills' => 'required|array', // Validate the skills array
        'skills.*' => 'exists:skills,id', 
        // 'category' => 'required|string',
    ]);

    // Now, $validatedData is defined and can be used inside the closure.
    DB::transaction(function () use ($validatedData, $id) {
        // Find the internship by ID
        $internship = Internship::findOrFail($id);

        // Update the internship data
        $internship->update($validatedData);

        // Sync the selected skills with the internship
        $internship->skills()->sync($validatedData['skills']);
    });

    // Redirect back to the admin dashboard or a confirmation page
    return redirect()->route('admin.index')->with('success', 'Internship updated successfully!');
}

    //Delete internshipsS
    public function destroy($id) 
    {
        // Find the internship by its ID
        $internship = Internship::findOrFail($id);

        // Soft delete the internship
        $internship->delete();

        // Redirect or return a response
        return redirect()->route('admin.index')->with('deleted', 'Internship deleted successfully!');
    }

    //SUBMIT CV
   public function applyWithCv(Request $request, $id)
{
    try {
        // Validate the file
        $request->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $internship = Internship::findOrFail($id);
        $user = Auth::user();

        // Check if user has already applied
        $existingApplication = Application::where('internship_id', $internship->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingApplication) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'You have already applied for this internship!'], 400);
            }
            return redirect()->back()->with('error', 'You have already applied for this internship!');
        }

        // Handle the CV file upload
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('cvs', $fileName, 'public');

            // Store the application in the database
            Application::create([
                'internship_id' => $internship->id,
                'user_id' => $user->id,
                'cv' => $filePath,
            ]); 

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Application submitted successfully!']);
            }

            return redirect()->back()->with('success', 'Application submitted successfully!');
        }

        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'CV upload failed!'], 400);
        }

        return redirect()->back()->with('error', 'CV upload failed!');
        
    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
        
        return redirect()->back()->with('error', 'An error occurred while submitting your application.');
    }
}

    //VIEW MY APPLICATION
    public function myApplications()
    {
        // Get the authenticated user's ID
        $userId = Auth::id();

        // Fetch all applications belonging to the logged-in user
        $applications = Application::where('user_id', $userId)->with('internship')->get();

        return view('applications', compact('applications'));
    }

    //DELETE MY APPLICATION
    public function destroyApplication($id)
    {
        // Find the application by ID and delete it
        $application = Application::findOrFail($id);

        // Delete the application
        $application->delete();

        // Redirect back with a success message
        return redirect()->route('applications.my')->with('success', 'Application deleted successfully.');
    }

    public function showMyApplications(Request $request)
    {
        // Get the current authenticated admin
        $adminId = Auth::id();

        // Get all internship IDs posted by this admin
        $internshipIds = Internship::where('admin_id', $adminId)->pluck('id');

        // Get all applications for these internships and eager load the related user and internship data
        $query = Application::with('user', 'internship')->whereIn('internship_id', $internshipIds);

        // Handle sorting
        if ($request->has('sortBy')) {
            $sortBy = $request->get('sortBy');
            if ($sortBy === 'created_at_desc') { 
                $query->orderBy('created_at', 'desc');
            } elseif ($sortBy === 'created_at_asc') {
                $query->orderBy('created_at', 'asc');
            }
        } else {
            // Default sort order if none is specified
            $query->orderBy('created_at', 'desc');
        }

        $applications = $query->get();

        return view('admin.applicants', compact('applications'));
    }


/**
 * Accept an application and send an email.
 */
 public function acceptApplication(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        $application->status = 'accepted';
        $application->save();

        $userEmail = $application->user->email;

        // The variable containing the string message
       $messagess = $request->input('message', 'Your application has been accepted...');
        
        // We use $mail as the closure parameter to avoid the conflict
        Mail::send('email.application_status', ['messagess' => $messagess], function ($mail) use ($userEmail) {
            $mail->to($userEmail)
                 ->subject('Congratulations! Your Application Has Been Accepted');
        });

        return redirect()->back()->with('success', 'Application accepted and email sent!');
    }

    public function rejectApplication(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        $application->status = 'rejected';
        $application->save();

        $userEmail = $application->user->email;

        // The variable containing the string message
         $messagess = $request->input('message', 'Your application has been rejected.');
        
        // We use $mail as the closure parameter to avoid the conflict
        Mail::send('email.application_status', ['messagess' => $messagess], function ($mail) use ($userEmail) {
            $mail->to($userEmail)
                 ->subject('Update on Your Internship Application');
        });

        return redirect()->back()->with('success', 'Application rejected and email sent!');
    }
    
 

    public function deleteApplication($id)
    {
        $application = Application::findOrFail($id);

        // Delete the application/
        $application->delete();

        return redirect()->route('my.applicants')->with('success', 'Application deleted successfully!');
    }

//skills code

 public function manageSkill()
    {
        $user = Auth::user();
        // Assuming skills are stored as a comma-separated string or a JSON array
        // We'll pass the skills to the view
        $userSkills = $user->skills ?? '';

        return view('manage', compact('userSkills'));
    }

    /**
     * Update the user's skills.
     */
    public function updateSkill(Request $request)
    {
        $request->validate([
            'skills' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->skills = $request->input('skills');
        $user->save();

        return redirect()->route('skills.manage')->with('success', 'Your skills have been updated successfully!');
    }






















    
}








