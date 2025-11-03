@extends('layouts.app')
@section('title', 'افزودن دسته‌بندی')

@section('content')
    <h3>افزودن دسته‌بندی</h3>
    <form action="{{ route('categories.store') }}" method="POST" class="card p-4">
        @csrf
        <div class="mb-3">
            <label>نام</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>توضیحات</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">ذخیره</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
@endsection
