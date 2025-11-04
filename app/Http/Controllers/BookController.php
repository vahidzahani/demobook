<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // شروع کوئری: فقط کتاب‌های کاربر فعلی
        $query = Book::where('user_id', Auth::id())
            ->with('category');

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($cat) use ($search) {
                        $cat->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // اجرای کوئری
        $books = $query->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        // فقط دسته‌بندی‌های کاربر فعلی
        $categories = Category::where('user_id', Auth::id())
            ->pluck('name', 'id');

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['title', 'author', 'publisher', 'category_id']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('cover_image')) {
            $imageName = time() . '_' . $request->file('cover_image')->getClientOriginalName();

            // مسیر public_html/covers
            $path = $_SERVER['DOCUMENT_ROOT'] . '/covers';
            if (!file_exists($path)) {
                mkdir($path, 0775, true);
            }

            $request->file('cover_image')->move($path, $imageName);
            $data['cover_image'] = 'covers/' . $imageName;
        }

        Book::create($data);
        return redirect()->route('books.index')->with('success', 'کتاب با موفقیت اضافه شد.');
    }

    public function edit(Book $book)
    {

        $categories = Category::where('user_id', Auth::id())
            ->pluck('name', 'id');

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        if ($book->user_id !== Auth::id()) {
            abort(403, 'شما اجازه ویرایش این کتاب را ندارید.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('cover_image');

        if ($request->hasFile('cover_image')) {
            // حذف فایل قبلی (اگر وجود دارد)
            if ($book->cover_image && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $book->cover_image)) {
                unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $book->cover_image);
            }

            $imageName = time() . '_' . $request->file('cover_image')->getClientOriginalName();

            // مسیر public_html/covers
            $path = $_SERVER['DOCUMENT_ROOT'] . '/covers';
            if (!file_exists($path)) {
                mkdir($path, 0775, true);
            }

            $request->file('cover_image')->move($path, $imageName);
            $data['cover_image'] = 'covers/' . $imageName;
        }

        $book->update($data);
        return redirect()->route('books.index')->with('success', 'کتاب ویرایش شد.');
    }

    public function destroy(Book $book)
    {
        if ($book->user_id !== Auth::id()) {
            abort(403, 'شما اجازه حذف این کتاب را ندارید.');
        }

        // حذف فایل کاور از public_html
        if ($book->cover_image && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $book->cover_image)) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'کتاب حذف شد.');
    }
}
