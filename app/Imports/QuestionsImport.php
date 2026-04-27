<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Collection;

class QuestionsImport implements ToModel, WithStartRow, WithValidation
{
    /**
     * @var Collection
     */
    protected $categories;

    /**
     * Constructor: Load categories once to speed up the import
     * and avoid making a database query for every single row.
     */
    public function __construct()
    {
        $this->categories = Category::all();
    }

    /**
     * Start reading from row 2 (skips the header row)
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
     * Validate the rows before inserting
     */
    public function rules(): array
    {
        return [
            '0' => 'required|string',               // Column A: Category Name
            '1' => 'required|string',               // Column B: Question
            '2' => 'required|string',               // Column C: Option A
            '3' => 'required|string',               // Column D: Option B
            '6' => 'required|in:A,B,C,D,a,b,c,d',   // Column G: Correct Answer
        ];
    }

    /**
     * Custom friendly error messages
     */
    public function customValidationMessages()
    {
        return [
            '0.required' => 'Category Name is required.',
            '6.in' => 'The correct answer must be A, B, C, or D.',
        ];
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Skip completely empty rows
        if (!isset($row[0]) || empty($row[1])) {
            return null;
        }

        // 1. Clean the Excel input: remove spaces and make it lowercase
        // Example: " MATH  " becomes "math"
        $excelCategoryName = strtolower(trim($row[0])); 

        // 2. Search our pre-loaded categories collection case-insensitively
        $category = $this->categories->first(function ($cat) use ($excelCategoryName) {
            return strtolower(trim($cat->name)) === $excelCategoryName;
        });

        // 3. If no match is found, throw our friendly error
        if (!$category) {
            $error = \Illuminate\Validation\ValidationException::withMessages([
                '0' => ["The category '" . trim($row[0]) . "' does not exist. Check your spelling!"],
            ]);
            throw $error;
        }

        // 4. Create the Question with the found Category ID
        return new Question([
            'category_id'    => $category->id,
            'question_text'  => $row[1],
            'option_a'       => $row[2],
            'option_b'       => $row[3],
            'option_c'       => $row[4] ?? null,
            'option_d'       => $row[5] ?? null,
            'correct_answer' => strtoupper(trim($row[6])), // Forces "a" to become "A"
            'difficulty'     => ucfirst(strtolower(trim($row[7] ?? 'Easy'))), // Forces "EASY" to "Easy"
            'points'         => $row[8] ?? 10,
            'hint'           => $row[9] ?? null,
            'explanation'    => $row[10] ?? null,
        ]);
    }
}