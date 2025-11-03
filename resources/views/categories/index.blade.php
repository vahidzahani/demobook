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
                                <div class="d-flex gap-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="fas fa-pencil-alt"></i>
                                        ویرایش
                                    </a>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                                        onclick="confirmDelete( '{{ route('categories.destroy', $category) }}', 'دسته‌بندی: {{ addslashes(htmlspecialchars($category->name, ENT_QUOTES)) }}' )">
                                        <i class="fas fa-times"></i>
                                        حذف
                                    </button>
                                </div>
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
