<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Skill;

class UserSkillController extends Controller
{
    /**
     * Display a listing of skills for the authenticated user.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get all available skills from the database.
        $allSkills = Skill::orderBy('name')->get();

        // Check if a user is currently authenticated to prevent errors.
        if (Auth::check()) {
            // If logged in, retrieve the user's skills and pluck their IDs.
            $userSkills = Auth::user()->skills->pluck('id')->toArray();
        } else {
            // If not logged in, default to an empty array.
            $userSkills = [];
        }

        return view('skills', compact('allSkills', 'userSkills'));
    }

    /**
     * Update the authenticated user's skills.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
        ]);

        // Ensure a user is authenticated before attempting to sync skills.
        if (Auth::check()) {
            $user = Auth::user();
            $user->skills()->sync($request->input('skills', []));
        }

        return redirect()->route('user.skills.index')->with('success', 'Your skills have been updated successfully!');
    }
}
