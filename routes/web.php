<?php

// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\InternshipController;
// use App\Http\Controllers\AdminController;

// use App\Models\Internship;
// use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\UserSkillController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SuperadminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');
Route::get('/', [InternshipController::class, 'showWelcome'])->name('dashboard');



Route::get('/register/company', [RegisteredUserController::class, 'createCompany'])
    ->middleware('guest')
    ->name('company.register'); 

// Route for handling the company registration submission
Route::post('/register/company', [RegisteredUserController::class, 'storeCompany'])
    ->middleware('guest')->name('company.register.store');


// Route::get('/home', function () {
//     return view('home');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/index', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/internships/create', [InternshipController::class, 'create'])->name('internships.create');
    Route::post('/internships/store', [InternshipController::class, 'store'])->name('internships.store');
    Route::get('/internships/{id}', [InternshipController::class, 'internshipDetail'])->name('internship.detail');
    Route::get('/internship/{id}/edit', [InternshipController::class, 'edit'])->name('internship.edit');
    Route::put('/internship/{id}', [InternshipController::class, 'update'])->name('internship.update');
    Route::delete('/internships/{id}', [InternshipController::class, 'destroy'])->name('internships.destroy');
    Route::get('/applicants', [InternshipController::class, 'showMyApplications'])->name('my.applicants');
    Route::delete('/applications/{id}', [InternshipController::class, 'deleteApplication'])->name('application.delete');

    Route::post('/applications/{id}/accept', [InternshipController::class, 'acceptApplication'])->name('application.accept');
    Route::post('/applications/{id}/reject', [InternshipController::class, 'rejectApplication'])->name('application.reject');

    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');

    Route::put('/admin/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::delete('/admin/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
});

//public route to search internships
Route::get('/search-internships', [InternshipController::class, 'showRecommendedInternships'])->name('search.internships');

Route::get('/search-internships/all', [InternshipController::class, 'recommended'])->name('internships.recommended');
Route::get('/search-internships/skillBased', [InternshipController::class, 'skillBasedMatches'])->name('internships.skill_based_matches');
//for auth

Route::middleware([UserMiddleware::class])->group(function () {
    Route::get('/home', [InternshipController::class, 'home'])->name('home');
    Route::get('/internships-details', [InternshipController::class, 'internshipView'])->name('internship.view');

    Route::get('/internshipMore/{id}', [InternshipController::class, 'internshipMore'])->name('internship.more');
    Route::post('/internships/{id}/apply', [InternshipController::class, 'applyWithCv'])->name('internship.apply');
    Route::get('/my-applications', [InternshipController::class, 'myApplications'])->name('applications.my');
    Route::get('/cv/view/{filename}', [InternshipController::class, 'viewCv'])->name('cv.view');
    Route::delete('/applications/{id}', [InternshipController::class, 'destroyApplication'])->name('applications.destroy');

    Route::get('/my-skills', [UserSkillController::class, 'index'])->name('user.skills.index');
    Route::post('/my-skills', [UserSkillController::class, 'update'])->name('user.skills.update');

    //for nav bar

    //for footer
    Route::get('/community', [InternshipController::class, 'community'])->name('community.view');
    Route::get('/services', [InternshipController::class, 'services'])->name('services.view');
});
Route::get('/form', [InternshipController::class, 'view'])->name('form.view');
Route::get('/about', [InternshipController::class, 'about'])->name('about.view');
Route::get('/contact', [InternshipController::class, 'contact'])->name('contact.view');

//for saved internships
Route::post('/internships/{internship}/save', [InternshipController::class, 'toggleSave'])
    ->name('internships.toggle-save');
// Route::get('/search-internships/{saved?}', [InternshipController::class, 'searchInternships'])->name('search.internships');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware([SuperadminMiddleware::class])->group(function () {
    Route::get('/super-admin', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');

    Route::get('/companies', [SuperAdminController::class, 'companies'])->name('companies');
    Route::get('/super-admin/companies/{id}', [SuperAdminController::class, 'showCompany'])->name('super.company.show');
    Route::delete('/companies/{id}', [SuperAdminController::class, 'deleteCompany'])->name('companies.delete');
    Route::post('/companies/{id}/toggle-status', [SuperAdminController::class, 'toggleCompanyStatus'])->name('companies.toggle-status');

    Route::get('/internship/{id}/details', [SuperAdminController::class, 'viewPostDetails'])->name('internship.details'); 
    Route::delete('/internships/{id}/delete-post', [SuperAdminController::class, 'remove'])->name('internships.remove');


    Route::get('/users', [SuperAdminController::class, 'users'])->name('superadmin.users.index'); 
    Route::get('/users/{id}/show', [SuperAdminController::class, 'showUser'])->name('superadmin.users.show');

    Route::delete('/users/{id}', [SuperAdminController::class, 'deleteUser'])->name('superadmin.users.delete');
    Route::post('/users/{id}/toggle-status', [SuperAdminController::class, 'toggleUserStatus'])->name('superadmin.users.toggle-status');

    
    // You'll need routes for status updates if those buttons are functional later 
    // Route::post('/application/{id}/status', [SuperAdminController::class, 'updateApplicationStatus'])->name('application.update.status');

});

require __DIR__.'/auth.php';
