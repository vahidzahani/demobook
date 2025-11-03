<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())
            ->withCount('books')
            ->get();

        return view('categories.index', compact('categories'));
    }
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string'
        ]);

        // Category::create($request->all());
        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('categories.index')->with('success', 'دسته‌بندی اضافه شد.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string'
        ]);

        $category->update($request->all());
        return redirect()->route('categories.index')->with('success', 'دسته‌بندی ویرایش شد.');
    }

    public function destroy(Category $category)
    {



        $bookCount = $category->books()->count();

        if ($bookCount > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "این دسته‌بندی با {$bookCount} کتاب مرتبط است. ابتدا کتاب‌ها را حذف یا دسته‌بندی آن‌ها را تغییر دهید.");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }
}
