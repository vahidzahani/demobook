@extends('layouts.app')
@section('title', 'افزودن کتاب')

@section('content')
    <h3>افزودن کتاب</h3>
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>عنوان <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>نویسنده <span class="text-danger">*</span></label>
                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>ناشر</label>
                <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>دسته‌بندی <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">انتخاب کنید</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label>تصویر جلد</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*">
            <small class="text-muted">حداکثر 2MB - JPG, PNG, GIF</small>
        </div>
        <button type="submit" class="btn btn-primary">ذخیره</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
@endsection
