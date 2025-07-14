<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class DashboardController extends Controller
{
public function dashboard()
{
    $totalUsers = User::count();
    $activePlayers = User::where('role', 'user')->count();

    // Total possible levels across all categories (for example: 4 categories * 15 levels each = 60)
    $totalLevels = 60;

    // Completed levels (from unlocked_levels)
    $completedLevels = DB::table('unlocked_levels')->count();

    // Calculate overall game progress (average completion)
    $gameProgress = $totalLevels > 0 ? round(($completedLevels / $totalLevels) * 100) : 0;

    // Activities
    $activities = DB::table('unlocked_levels')
        ->join('users', 'unlocked_levels.user_id', '=', 'users.id')
        ->select(
            'users.name as user_name',
            'unlocked_levels.category',
            'unlocked_levels.level',
            'unlocked_levels.stars',
            'unlocked_levels.points',
            'unlocked_levels.created_at'
        )
        ->orderBy('unlocked_levels.created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($activity) {
            $activity->created_at = \Carbon\Carbon::parse($activity->created_at);
            return $activity;
        });

    return view('admin.dashboard', compact('totalUsers', 'activePlayers', 'activities', 'gameProgress'));
}

}
