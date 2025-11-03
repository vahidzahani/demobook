@extends('layouts.app')
@section('title', 'ثبت‌نام')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center bg-primary text-white">
                    <h4>ثبت‌نام در کتابخانه شخصی</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- نام -->
                        <div class="mb-3">
                            <label for="name" class="form-label">نام کامل</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ایمیل -->
                        <div class="mb-3">
                            <label for="email" class="form-label">ایمیل</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- رمز عبور -->
                        <div class="mb-3">
                            <label for="password" class="form-label">رمز عبور</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- تأیید رمز -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">تأیید رمز عبور</label>
                            <input id="password_confirmation" type="password" class="form-control"
                                name="password_confirmation" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                ثبت‌نام
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <p>قبلاً ثبت‌نام کردید؟
                                <a href="{{ route('login') }}" class="text-primary">وارد شوید</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
