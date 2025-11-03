@extends('layouts.app')
@section('title', 'ویرایش دسته‌بندی')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">ویرایش دسته‌بندی</h3>
                <span class="badge bg-primary fs-6">{{ $category->name }}</span>
            </div>

            <form action="{{ route('categories.update', $category) }}" method="POST" class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-semibold">نام دسته‌بندی</label>
                        <input type="text" name="name" class="form-control form-control-lg"
                            value="{{ old('name', $category->name) }}" required placeholder="نام دسته‌بندی را وارد کنید...">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">توضیحات</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="توضیحات اختیاری...">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">بازگشت</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>به‌روزرسانی
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
