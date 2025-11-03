@extends('layouts.app')
@section('title', 'کتاب‌ها')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="mb-0">کتاب‌ها</h3>
        <div class="text-muted small">
            @if (request('search'))
                {{ $books->count() }} نتیجه برای "{{ request('search') }}"
            @else
                {{ $books->count() }} کتاب در مجموع
            @endif
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-success">افزودن کتاب</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0" id="books-table">
                <thead class="table-light">
                    <tr>
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th>نویسنده</th>
                        <th>ناشر</th>
                        <th>دسته‌بندی</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- ردیف نامرئی برای جلوگیری از خطای DataTables -->
                    <tr class="d-none">
                        <td data-sort="0"></td>
                        <td data-sort="0"></td>
                        <td data-sort="0"></td>
                        <td data-sort="0"></td>
                        <td data-sort="0"></td>
                        <td data-sort="0"></td>
                    </tr>

                    @forelse ($books as $book)
                        <tr>
                            <td>
                                @if ($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded"
                                        style="width:50px;height:50px;object-fit:cover;" alt="{{ $book->title }}"
                                        loading="lazy">
                                @else
                                    <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;font-size:10px;">
                                        بدون تصویر
                                    </div>
                                @endif
                            </td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->publisher ?? '-' }}</td>
                            <td>{{ $book->category->name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                <button type="button" class="btn btn-sm btn-danger"
                                    onclick="confirmDelete(
                            '{{ route('books.destroy', $book) }}',
                            'کتاب: {{ addslashes(htmlspecialchars($book->title, ENT_QUOTES)) }}'
                        )">
                                    حذف
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                @if (request('search'))
                                    هیچ کتابی با "<strong>{{ request('search') }}</strong>" پیدا نشد.
                                @else
                                    هنوز هیچ کتابی اضافه نشده است.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#books-table').DataTable({
                responsive: true,
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/fa.json'
                },
                pageLength: 10,
                columnDefs: [{
                    orderable: false,
                    targets: [0, 5]
                }]
            });
        });
    </script>
@endpush
