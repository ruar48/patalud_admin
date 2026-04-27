<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use App\Models\UnlockedLevel;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller
{


public function index(Request $request)
{
    $gradeLevel = $request->query('grade_level');
    $section = $request->query('section');

    $unlockedLevelsQuery = UnlockedLevel::with('user');

    // Apply filters using relationship
    if ($gradeLevel || $section) {
        $unlockedLevelsQuery->whereHas('user', function($query) use ($gradeLevel, $section) {
            if ($gradeLevel) {
                $query->where('grade_level', $gradeLevel);
            }
            if ($section) {
                $query->where('section', $section);
            }
        });
    }

    $unlockedLevels = $unlockedLevelsQuery->get();

    $avgStarsPerCategory = UnlockedLevel::select('category', DB::raw('AVG(stars) as avg_stars'))
        ->groupBy('category')->pluck('avg_stars', 'category');

    $avgPointsPerCategory = UnlockedLevel::select('category', DB::raw('AVG(points) as avg_points'))
        ->groupBy('category')->pluck('avg_points', 'category');

    $levelsPerUser = UnlockedLevel::select('user_id', DB::raw('COUNT(*) as total_levels'))
        ->groupBy('user_id')->pluck('total_levels', 'user_id');

    $starsPerUser = UnlockedLevel::select('user_id', DB::raw('SUM(stars) as total_stars'))
        ->groupBy('user_id')->pluck('total_stars', 'user_id');

    $userNames = User::pluck('name', 'id');

    return view('admin.report', [
        'unlockedLevels' => $unlockedLevels,
        'chartData' => [
            'avgStarsPerCategory' => $avgStarsPerCategory,
            'avgPointsPerCategory' => $avgPointsPerCategory,
            'levelsPerUser' => $levelsPerUser,
            'starsPerUser' => $starsPerUser,
            'userNames' => $userNames,
        ],
        'filter' => [
            'grade_level' => $gradeLevel,
            'section' => $section,
        ]
    ]);
}


    public function download()
    {
        $filename = 'user_progress_' . now()->format('Ymd_His') . '.csv';
        $unlockedLevels = UnlockedLevel::with('user', 'categoryModel')->get();

        $headers = ['Content-Type' => 'text/csv'];
        $columns = ['User', 'Category', 'Level', 'Stars', 'Points', 'Date Unlocked'];

        $callback = function () use ($unlockedLevels, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($unlockedLevels as $progress) {
                fputcsv($file, [
                    $progress->user->name ?? 'N/A',
                    $progress->category,
                    $progress->level,
                    $progress->stars,
                    $progress->points,
                    $progress->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, array_merge($headers, [
            'Content-Disposition' => "attachment; filename={$filename}",
        ]));
    }


}
