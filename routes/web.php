<?php

// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\InternshipController;
// use App\Http\Controllers\AdminController;

// use App\Models\Internship;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\UserSkillController; 
// use App\Http\Controllers\AdminSkillController; 

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\UserSkillController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;


Route::get('/', function () {
    return view('welcome'); 
})->name('dashboard');
Route::get('/', [InternshipController::class, 'showWelcome'])->name('dashboard');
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


    Route::get('/internships/recommended', [InternshipController::class, 'showRecommendedInternships'])
    ->name('internships.recommended');

// This new route will show internships based on the user's skills
    Route::get('/internships/skill-matches', [InternshipController::class, 'showSkillBasedInternships'])
    ->name('internships.skill_based_matches');



    //for nav bar
    Route::get('/form', [InternshipController::class, 'view'])->name('form.view');
    Route::get('/about', [InternshipController::class, 'about'])->name('about.view');
    Route::get('/contact', [InternshipController::class, 'contact'])->name('contact.view');
    
    //for footer
    Route::get('/community', [InternshipController::class, 'community'])->name('community.view');
    Route::get('/services', [InternshipController::class, 'services'])->name('services.view');
});

//for saved internships
Route::post('/internships/{internship}/save', [InternshipController::class, 'toggleSave'])
    ->name('internships.toggle-save');
// Route::get('/search-internships/{saved?}', [InternshipController::class, 'searchInternships'])->name('search.internships');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
