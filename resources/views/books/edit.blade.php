@extends('layouts.app')
@section('title', 'ویرایش کتاب')

@section('content')
    <h3>ویرایش: {{ $book->title }}</h3>
    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>عنوان</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>نویسنده</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}"
                    required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>ناشر</label>
                <input type="text" name="publisher" class="form-control"
                    value="{{ old('publisher', $book->publisher) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>دسته‌بندی</label>
                <select name="category_id" class="form-select" required>
                    <option value="">انتخاب کنید</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}"
                            {{ old('category_id', $book->category_id) == $id ? 'selected' : '' }}>{{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label>تصویر فعلی</label><br>
            @if ($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded mb-2" style="max-height:100px;">
            @else
                <p class="  class="text-muted">بدون تصویر</p>
            @endif
        </div>
        <div class="mb-3">
            <label>تصویر جدید</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">به‌روزرسانی</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
@endsection
