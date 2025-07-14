<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\AnsweredQuestion;
use App\Models\Category;

class QuestionController extends Controller
{

public function getRandomQuestion($categoryName, Request $request)
{
    $difficulty = $request->query('difficulty');
    $userId = $request->query('user_id');

    $category = Category::where('name', $categoryName)->first();

    if (!$category) {
        return response()->json(['error' => 'Category not found.'], 404);
    }

    $categoryIds = $category->parent_id === null
        ? Category::where('parent_id', $category->id)->pluck('id')->toArray()  // get children
        : [$category->id];

    $answeredIds = AnsweredQuestion::where('user_id', $userId)->pluck('question_id');

    $query = Question::whereIn('category_id', $categoryIds)
        ->whereNotIn('id', $answeredIds);

    if ($difficulty) {
        $query->where('difficulty', $difficulty);
    }

    $question = $query->inRandomOrder()->first();

    if (!$question) {
        return response()->json(['error' => 'No new questions found.'], 404);
    }

    return response()->json($question);
}





}
