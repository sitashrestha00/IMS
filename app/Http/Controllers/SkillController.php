<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
   public function index()
    {
        $skills = Skill::orderBy('name')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:skills,name',
            'skill_category' => 'required|string|max:255',
        ]);

        Skill::create($request->all());
        

        return redirect()->back()->with('success', 'Skill added successfully!');
    }


  public function update(Request $request, Skill $skill)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:skills,name,' . $skill->id,
        'skill_category' => 'required|string|max:255',
    ]);

    // This line gets the user's submitted category and normalizes it.
    $normalizedCategory = ucwords(trim($request->skill_category));

    // This is the key part. It finds the existing skill and updates its attributes.
    $skill->update([
        'name' => $request->name,
        'skill_category' => $normalizedCategory, // The old category is overwritten here
    ]);

    return redirect()->back()->with('success', 'Skill updated successfully!');
}



public function destroy(Skill $skill)
{
    $skill->delete();
    return redirect()->back()->with('success', 'Skill deleted successfully!');
}









}