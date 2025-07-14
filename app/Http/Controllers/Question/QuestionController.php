<?php

namespace App\Http\Controllers\Question;

use App\Http\Controllers\Controller;

use App\Models\Question;
use App\Models\Category;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // Display all questions
    public function index()
    {
        $questions = Question::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.question', compact('questions', 'categories'));
    }

    // Store a new question
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text'    => 'required|string',
            'option_a'         => 'required|string',
            'option_b'         => 'required|string',
            'option_c'         => 'nullable|string',
            'option_d'         => 'nullable|string',
            'correct_answer'   => 'required|in:A,B,C,D',
            'difficulty'       => 'required|in:Easy,Medium,Hard',
            'points'           => 'required|integer|min:0',
            'hint'             => 'nullable|string',
            'explanation'      => 'nullable|string',
            'category_id'      => 'required|exists:categories,id',
        ]);

        Question::create($validated);

        return redirect()->route('questions.index')->with('success', 'Question added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'points' => 'required|integer',
            'hint' => 'nullable|string',
            'explanation' => 'nullable|string',
        ]);

        $question = Question::findOrFail($id);

        $question->update([
            'question_text' => $request->question_text,
            'category_id' => $request->category_id,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
            'difficulty' => $request->difficulty,
            'points' => $request->points,
            'hint' => $request->hint,
            'explanation' => $request->explanation,
        ]);

        return redirect()->route('questions.index')->with('success', 'Question updated successfully.');
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('questions.index')->with('success', 'Question deleted successfully.');
    }
}
