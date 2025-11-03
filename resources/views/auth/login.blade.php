@extends('layouts.app')
@section('title', 'ورود')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        ورود به کتابخانه
                    </h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- ایمیل -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">ایمیل</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autofocus placeholder="example@email.com">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- رمز عبور -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">رمز عبور</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    placeholder="رمز عبور خود را وارد کنید">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- یادآوری -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted small" for="remember">
                                <i class="fas fa-check me-1"></i>
                                مرا به خاطر بسپار
                            </label>
                        </div>

                        <!-- دکمه ورود -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                ورود به حساب
                            </button>
                        </div>

                        <!-- لینک ثبت‌نام -->
                        <div class="text-center pt-3 border-top">
                            <p class="text-muted small mb-0">حساب کاربری ندارید؟
                                <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">
                                    <i class="fas fa-user-plus me-1"></i>
                                    ثبت‌نام
                                </a>
                            </p>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light py-2">
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-code text-primary me-1"></i>
                            توسعه‌یافته توسط
                            <a href="https://github.com/vahidzahani" target="_blank" class="text-decoration-none">
                                <i class="fab fa-github me-1"></i>vahidzahani
                            </a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
