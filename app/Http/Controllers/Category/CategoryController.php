<?php
namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function showCategory()
    {
        // Fetch all categories
$categories = Category::with('children')->get();

        return view('admin.category', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create([
            'name' => trim($request->name),
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('categories')->with('success', 'Category created successfully.');
    }



    public function destroy($id)
    {
        // Find the category by ID
        $category = Category::findOrFail($id);

        // Delete the category
        $category->delete();

        // Redirect with a success message
        return redirect()->route('categories')->with('success', 'Category deleted successfully');
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $id,
        'slug' => 'nullable|string',
        'parent_id' => 'nullable|exists:categories,id|not_in:' . $id, // prevent self-parenting
    ]);

    $category = Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'slug' => $request->slug,
        'parent_id' => $request->parent_id,
    ]);

    return redirect()->route('categories')->with('success', 'Category updated successfully.');
}



}
