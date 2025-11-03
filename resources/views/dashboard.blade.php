@extends('layouts.app')
@section('title', 'داشبورد')

@section('content')
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h5 class="card-title text-primary">تعداد کتاب‌ها</h5>
                    <h2>{{ \App\Models\Book::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">تعداد دسته‌بندی‌ها</h5>
                    <h2>{{ \App\Models\Category::count() }}</h2>
                </div>
            </div>
        </div>
    </div>
@endsection
