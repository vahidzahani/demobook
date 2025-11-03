@extends('layouts.app')
@section('title', 'افزودن دسته‌بندی')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h3 class="mb-4">افزودن دسته‌بندی جدید</h3>

            <form action="{{ route('categories.store') }}" method="POST" class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">نام دسته‌بندی</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required placeholder="نام دسته‌بندی را وارد کنید...">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">توضیحات</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="توضیحات اختیاری...">{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">بازگشت</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>ذخیره دسته‌بندی
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
