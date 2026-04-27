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
    if (auth()->user()->role !== 'superadmin') {
        abort(403);
    }

    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
        'parent_id' => 'nullable|exists:categories,id',
        'year_level' => 'nullable|string|max:50',
        'admin_ids' => 'nullable|array',
        'admin_ids.*' => 'exists:users,id',
    ]);

    $category = Category::create([
        'name' => trim($request->name),
        'parent_id' => $request->parent_id,
            'year_level' => $request->year_level, // add this

    ]);

    // Assign admins (SUPERADMIN only)
    if ($request->filled('admin_ids')) {
        $category->admins()->sync(
            \App\Models\User::whereIn('id', $request->admin_ids)
                ->where('role', 'admin')
                ->pluck('id')
        );
    }

    return redirect()->route('categories')->with('success', 'Category created successfully.');
}




public function destroy($id)
{
    if (auth()->user()->role !== 'superadmin') {
        abort(403);
    }

    Category::findOrFail($id)->delete();

    return redirect()->route('categories')->with('success', 'Category deleted successfully');
}


public function update(Request $request, $id)
{
    if (auth()->user()->role !== 'superadmin') {
        abort(403);
    }

    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $id,
        'parent_id' => 'nullable|exists:categories,id|not_in:' . $id,
        'year_level' => 'nullable|string|max:50',
        'admin_ids' => 'nullable|array',
        'admin_ids.*' => 'exists:users,id',
    ]);

    $category = Category::findOrFail($id);

    $category->update([
        'name' => $request->name,
        'parent_id' => $request->parent_id,
            'year_level' => $request->year_level, // add this

    ]);

    // Update assigned admins
    if ($request->filled('admin_ids')) {
        $category->admins()->sync(
            \App\Models\User::whereIn('id', $request->admin_ids)
                ->where('role', 'admin')
                ->pluck('id')
        );
    }

    return redirect()->route('categories')->with('success', 'Category updated successfully.');
}




}