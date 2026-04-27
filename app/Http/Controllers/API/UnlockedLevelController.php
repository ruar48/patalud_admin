<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UnlockedLevel;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Category;

class UnlockedLevelController extends Controller
{
public function getUnlockedLevels(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'category' => 'required|string'
    ]);

    $user = User::findOrFail($request->user_id);

    $category = Category::where('name', $request->category)->first();

    // ❌ Category not found
    if (!$category) {
        return response()->json([
            'error' => 'Category not found'
        ], 404);
    }

    // 🚫 Grade restriction
    if ($category->year_level !== null && $user->grade_level < $category->year_level) {
        return response()->json([
            'locked' => true,
            'reason' => 'Grade level too low',
            'required_year_level' => $category->year_level
        ], 403);
    }

    // ✅ Allowed → fetch unlocked levels
    $levels = UnlockedLevel::where('user_id', $user->id)
        ->where('category', $request->category)
        ->get(['level', 'stars', 'points']);

    return response()->json([
        'locked' => false,
        'unlocked_levels' => $levels
    ]);
}

    // POST: Store or update stars and points after level completion
    public function submitLevelResults(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category' => 'required|string',
            'level' => 'required|integer',
            'stars' => 'required|integer|min:0|max:3',
            'points' => 'required|integer|min:0'
        ]);

        $entry = UnlockedLevel::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'category' => $validated['category'],
                'level' => $validated['level'],
            ],
            [
                'stars' => $validated['stars'],
                'points' => $validated['points'],
            ]
        );

        return response()->json(['success' => true, 'data' => $entry]);
    }

    public function LeaderBoards(Request $request)
    {
        // In DashboardController or a dedicated API
        $leaderboard = DB::table('unlocked_levels')
            ->join('users', 'unlocked_levels.user_id', '=', 'users.id')
            ->select(
                'users.id as user_id',
                'users.name as user_name',
                DB::raw('SUM(unlocked_levels.points) as total_points'),
                DB::raw('SUM(unlocked_levels.stars) as total_stars')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_points')  // Rank by points
            ->get();

        return response()->json([
            'status' => 'success',
            'leaderboard' => $leaderboard
        ]);

    }

  public function getUserRank(Request $request)
{
    $userId = $request->query('user_id');

    // Get all users sorted by total points to calculate rank
    $allUsers = DB::table('unlocked_levels')
        ->join('users', 'unlocked_levels.user_id', '=', 'users.id')
        ->select('users.id as user_id', DB::raw('SUM(unlocked_levels.points) as total_points'))
        ->groupBy('users.id')
        ->orderByDesc('total_points')
        ->get();

    // Calculate rank of the requested user
    $rank = 1;
    foreach($allUsers as $entry){
        if($entry->user_id == $userId) break;
        $rank++;
    }

    // Fetch only the requested user's data
    $userData = DB::table('unlocked_levels')
        ->join('users', 'unlocked_levels.user_id', '=', 'users.id')
        ->select(
            'users.id as user_id',
            'users.name as user_name',
            DB::raw('SUM(unlocked_levels.points) as total_points'),
            DB::raw('SUM(unlocked_levels.stars) as total_stars')
        )
        ->where('users.id', $userId)
        ->groupBy('users.id', 'users.name')
        ->first();

    if($userData) {
        $userData->rank = $rank; // Add rank to the user object
    }

    return response()->json([
        'status' => 'success',
        'user' => $userData
    ]);
}

}
