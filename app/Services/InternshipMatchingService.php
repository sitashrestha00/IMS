<?php

namespace App\Services;

use App\Models\User;
use App\Models\Internship;
use Illuminate\Support\Facades\DB;

class InternshipMatchingService
{
    /**
     * Finds and ranks internships for a given user based on their skills using Quick Sort Algorithm.
     *
     * @param User $user
     * @return \Illuminate\Support\Collection
     */
    public function getRecommendedInternships(User $user)
    {
        // 1. Get the skills of the current user.
        $userSkills = $user->skills->pluck('id')->toArray();
        if (empty($userSkills)) {
            return collect(); // Return an empty collection if the user has no skills.
        }

        // 2. Perform a raw SQL query to find internships with matching skills.
        // This simulates a graph traversal in a database-friendly way.
        // The query calculates a "match score" for each internship.
        $internships = Internship::select('internships.*', DB::raw('COUNT(internship_skill.skill_id) as match_score'))
            ->join('internship_skill', 'internships.id', '=', 'internship_skill.internship_id')
            ->whereIn('internship_skill.skill_id', $userSkills)
            ->groupBy('internships.id')
            ->orderBy('match_score', 'desc') // Order by the number of matched skills.
            ->limit(10) // Limit the results to the top 10 matches.
            ->get();

        return $internships;
    }
}

