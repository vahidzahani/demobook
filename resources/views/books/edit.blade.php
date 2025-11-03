@extends('layouts.app')
@section('title', 'ویرایش کتاب')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">ویرایش کتاب</h3>
                <span class="badge bg-primary fs-6">{{ $book->title }}</span>
            </div>

            <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data"
                class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @csrf @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">عنوان کتاب <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $book->title) }}" required placeholder="عنوان کتاب را وارد کنید...">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">نویسنده <span class="text-danger">*</span></label>
                            <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                                value="{{ old('author', $book->author) }}" required
                                placeholder="نام نویسنده را وارد کنید...">
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">ناشر</label>
                            <input type="text" name="publisher"
                                class="form-control @error('publisher') is-invalid @enderror"
                                value="{{ old('publisher', $book->publisher) }}" placeholder="نام ناشر را وارد کنید...">
                            @error('publisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">دسته‌بندی <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                                required>
                                <option value="">انتخاب دسته‌بندی</option>
                                @foreach ($categories as $id => $name)
                                    <option value="{{ $id }}"
                                        {{ old('category_id', $book->category_id) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">تصویر فعلی</label>
                            <div class="border rounded p-3 bg-light">
                                @if ($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded mb-2"
                                        style="max-height: 120px; max-width: 100%;">
                                    <div class="form-text text-center">تصویر فعلی کتاب</div>
                                @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-image fa-2x mb-2 d-block"></i>
                                        بدون تصویر
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">تصویر جدید</label>
                            <input type="file" name="cover_image"
                                class="form-control @error('cover_image') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/gif">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                فرمت‌های مجاز: JPG, PNG, GIF - حداکثر حجم: 2MB
                            </div>
                            @error('cover_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-end pt-4 border-top">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-4">لغو</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>به‌روزرسانی
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
