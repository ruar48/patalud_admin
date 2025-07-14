<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UnlockedLevel;

class UnlockedLevelController extends Controller
{
   public function getUnlockedLevels(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'category' => 'required|string'
    ]);

    $levels = UnlockedLevel::where('user_id', $request->user_id)
        ->where('category', $request->category)
        ->get(['level', 'stars', 'points']);


    return response()->json([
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
}
