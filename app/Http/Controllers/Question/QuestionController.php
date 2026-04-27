<?php

namespace App\Http\Controllers\Question;

use App\Http\Controllers\Controller;

use App\Models\Question;
use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport;
use Maatwebsite\Excel\Validators\ValidationException;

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

    // Import questions from CSV
// Import questions from Excel/CSV
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new QuestionsImport, $request->file('file'));
            
            return redirect()->route('questions.index')->with('success', 'Questions imported successfully!');
            
        } catch (ValidationException $e) {
            // This catches the WithValidation errors from the Import class
            $failures = $e->failures();
            $errorMessages = [];
            
            foreach ($failures as $failure) {
                // Example output: "Row 3: The Category ID does not exist in your database."
                $errorMessages[] = "Row " . $failure->row() . ": " . implode(', ', $failure->errors());
            }
            
            // We use standard HTML line breaks, so make sure your view outputs {!! session('error') !!} 
            // if you want line breaks, or just keep it simple as a string.
            return redirect()->route('questions.index')->with('error', 'Validation failed: ' . implode(' | ', $errorMessages));
            
        } catch (\Exception $e) {
            // Catches any other raw database or server errors
            return redirect()->route('questions.index')->with('error', 'System Error: ' . $e->getMessage());
        }
    }
}
