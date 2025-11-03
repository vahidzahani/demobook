@extends('layouts.app')
@section('title', 'داشبورد')
@php
    $userBooks = \App\Models\Book::where('user_id', auth()->id())->count();
    $userCategories = \App\Models\Category::where('user_id', auth()->id())->count();
@endphp
@section('content')
    <div class="row g-4">
        <!-- کارت کتاب‌ها -->
        <div class="col-md-6">
            <a href="{{ route('books.index') }}" class="text-decoration-none">
                <div class="card text-center border-primary h-100 dashboard-card">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h5 class="text-primary mb-3">کتاب‌های من</h5>
                        <h2 class="text-primary">{{ $userBooks }}</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- کارت دسته‌بندی‌ها -->
        <div class="col-md-6">
            <a href="{{ route('categories.index') }}" class="text-decoration-none">
                <div class="card text-center border-success h-100 dashboard-card">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h5 class="text-success mb-3">دسته‌بندی‌های من</h5>
                        <h2 class="text-success">{{ $userCategories }}</h2>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- فرم جستجو در داشبورد (قبلاً اضافه کردیم) -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">جستجوی سریع کتاب</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('books.index') }}" class="row g-3">
                <div class="col-12 col-md-8">
                    <input type="text" name="search" class="form-control form-control-lg"
                        placeholder="عنوان، نویسنده، ناشر یا دسته‌بندی..." value="{{ request('search') }}" autofocus>
                </div>
                <div class="col-12 col-md-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        جستجو
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- دکمه‌های سریع -->
    <div class="row g-3 mt-3">
        <div class="col-6 col-md-3">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary w-100">
                دسته‌بندی‌ها
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('books.index') }}" class="btn btn-outline-success w-100">
                همه کتاب‌ها
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('books.create') }}" class="btn btn-success w-100">
                افزودن کتاب
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary w-100">
                افزودن دسته‌بندی
            </a>
        </div>
    </div>
@endsection
