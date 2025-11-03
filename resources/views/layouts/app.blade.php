<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - کتابخانه شخصی</title>

    <!-- Bootstrap RTL + Icons + DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- فونت وزیر -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* فونت + RTL */
        body {
            font-family: 'Vazirmatn', Tahoma, sans-serif !important;
            direction: rtl;
            text-align: right;
            background: #f5f7fa;
            line-height: 1.7;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .table {
            font-size: 0.95rem;
        }

        .table th {
            font-weight: 600;
            background: #f8f9fa;
        }

        .table img {
            border-radius: 6px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.85rem;
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }

            h3 {
                font-size: 1.4rem;
            }

            .btn {
                font-size: 0.9rem;
                padding: 6px 12px;
            }

            .table {
                font-size: 0.85rem;
            }

            .table img {
                width: 40px !important;
                height: 40px !important;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 10px;
            }

            .d-flex.justify-content-between .btn {
                width: 100%;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .table img {
                width: 45px !important;
                height: 45px !important;
            }
        }

        @media (min-width: 992px) {
            .container {
                max-width: 1100px;
            }
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .alert {
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .dashboard-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12) !important;
        }

        .dashboard-card h2 {
            transition: all 0.3s ease;
        }

        .dashboard-card:hover h2 {
            transform: scale(1.1);
        }

        /* SweetAlert2 */
        .swal2-popup {
            border-radius: 16px !important;
            font-family: 'Vazirmatn', Tahoma, sans-serif !important;
        }

        .swal2-title {
            font-size: 1.4rem !important;
            font-weight: 600 !important;
        }

        .swal2-html-container {
            font-size: 1rem !important;
        }

        .swal2-confirm,
        .swal2-cancel {
            border-radius: 10px !important;
            font-weight: 500 !important;
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- jQuery اول -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap + DataTables -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.min.js"></script>

    <!-- SweetAlert2 بعد از jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- پیام موفقیت با SweetAlert2 -->
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'موفق!',
                text: '{{ session('success') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#d4edda',
                color: '#155724'
            });
        </script>
    @endif

    <!-- SweetAlert2 Delete Function -->
    <script>
        function confirmDelete(url, title) {
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: `حذف ${title} غیرقابل بازگشت است!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن',
                cancelButtonText: 'لغو',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger mx-2 px-4 py-2',
                    cancelButton: 'btn btn-secondary mx-2 px-4 py-2'
                },
                width: '420px',
                padding: '2rem',
                backdrop: `rgba(220, 53, 69, 0.9)`,
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    form.style.display = 'none';

                    const token = document.createElement('input');
                    token.name = '_token';
                    token.value = '{{ csrf_token() }}';
                    form.appendChild(token);

                    const method = document.createElement('input');
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>

    <!-- اسکریپت‌های صفحه -->
    @stack('scripts')
</body>

</html>
