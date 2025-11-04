<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            <i class="fas fa-book-open me-2"></i>
            کتابخانه
            @auth
                <span class="ms-2 small">
                    {{ Auth::user()->name }}
                </span>
            @endauth

        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                    <li class="nav-item mx-1">
                        <a class="nav-link d-flex align-items-center py-2 px-3 rounded" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user me-2"></i>
                            پروفایل
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link d-flex align-items-center py-2 px-3 rounded"
                            href="{{ route('categories.index') }}">
                            <i class="fas fa-folder me-2"></i>
                            دسته‌بندی‌ها
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link d-flex align-items-center py-2 px-3 rounded" href="{{ route('books.index') }}">
                            <i class="fas fa-book me-2"></i>
                            کتاب‌ها
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit"
                                class="nav-link btn btn-link p-0 d-flex align-items-center py-2 px-3 rounded text-light">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                خروج
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item mx-1">
                        <a class="nav-link d-flex align-items-center py-2 px-3 rounded" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            ورود
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link d-flex align-items-center py-2 px-3 rounded" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-2"></i>
                            ثبت‌نام
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
