@extends('layouts.app')
@section('title', 'ثبت‌نام')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-user-plus me-2"></i>
                        ثبت‌نام در کتابخانه
                    </h4>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- نام -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">نام کامل</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input id="name" type="text"
                                    class="form-control border-start-0 @error('name') is-invalid @enderror" name="name"
                                    value="{{ old('name') }}" required autofocus placeholder="نام و نام خانوادگی">
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ایمیل -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">آدرس ایمیل</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input id="email" type="email"
                                    class="form-control border-start-0 @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required placeholder="example@email.com">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- رمز عبور -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">رمز عبور</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input id="password" type="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    name="password" required placeholder="حداقل 8 کاراکتر">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- تأیید رمز -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">تأیید رمز عبور</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input id="password_confirmation" type="password" class="form-control border-start-0"
                                    name="password_confirmation" required placeholder="تکرار رمز عبور">
                            </div>
                        </div>

                        <!-- دکمه ثبت‌نام -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg py-2 fw-semibold">
                                <i class="fas fa-user-plus me-2"></i>
                                ایجاد حساب کاربری
                            </button>
                        </div>

                        <!-- لینک ورود -->
                        <div class="text-center pt-3 border-top">
                            <p class="text-muted mb-0">قبلاً ثبت‌نام کردید؟
                                <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    وارد شوید
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
