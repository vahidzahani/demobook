@extends('layouts.app')
@section('title', 'ویرایش دسته‌بندی')

@section('content')
    <h3>ویرایش: {{ $category->name }}</h3>
    <form action="{{ route('categories.update', $category) }}" method="POST" class="card p-4">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>نام</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>
        <div class="mb-3">
            <label>توضیحات</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">به‌روزرسانی</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
@endsection
