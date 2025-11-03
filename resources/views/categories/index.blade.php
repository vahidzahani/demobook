@extends('layouts.app')
@section('title', 'دسته‌بندی‌ها')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>دسته‌بندی‌ها</h3>
        <a href="{{ route('categories.create') }}" class="btn btn-success">افزودن</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0" id="categories-table">
                <thead class="table-light">
                    <tr>
                        <th>نام</th>
                        <th>توضیحات</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete(
            '{{ route('categories.destroy', $category) }}',
            'دسته‌بندی: {{ addslashes(htmlspecialchars($category->name, ENT_QUOTES)) }}'
        )">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#categories-table').DataTable({
                responsive: true,
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/fa.json'
                },
                pageLength: 10
            });
        });
    </script>
@endpush
