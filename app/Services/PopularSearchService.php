<?php

namespace App\Services;

use App\Models\SearchLog;
use Illuminate\Support\Facades\DB;

class PopularSearchService
{
    /**
     * Logs a single search event with a timestamp.
     *
     * @param string $term
     * @return void
     */
    public function logSearch(string $term): void
    {
        $sanitizedTerm = strtolower(trim($term));

        if ($sanitizedTerm) {
            SearchLog::create(['search_term' => $sanitizedTerm]);
        }
    }

    /**
     * Implements the Sliding Window Algorithm to get trending searches.
     *
     * @param int $days The size of the time window in days.
     * @param int $limit The number of trending terms to return.
     * @return \Illuminate\Support\Collection
     */
    public function getPopularSearches(int $days = 7, int $limit = 4)
    {
        // Calculate the start of our time window
        $windowStart = now()->subDays($days);

        // This query IS the Sliding Window algorithm:
        return SearchLog::query()
            // 1. Select the term and count occurrences AS "count"
            ->select('search_term', DB::raw('COUNT(search_term) as count'))
            // 2. Only include logs within our time window
            ->where('created_at', '>=', $windowStart)
            // 3. Group by the search term to count them up
            ->groupBy('search_term')
            // 4. Order by the highest count first
            ->orderByDesc('count')
            // 5. Limit to the top results
            ->limit($limit)
            // 6. Pluck just the term names to return
            ->pluck('search_term');
    }
}