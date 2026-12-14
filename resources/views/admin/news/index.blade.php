{{-- Danh sách tin tức (C02, C03, S2-4): lọc bằng query string, xóa qua Bootstrap Modal --}}
@extends('layouts.admin')

@section('title', 'Tin tức | Quản trị vCraft')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Tin tức</h1>
        <a class="btn btn-primary" href="{{ route('admin.news.create') }}">+ Tạo tin</a>
    </div>

    {{-- Bộ lọc bằng query string (GET) --}}
    <form class="row g-2 align-items-end mb-3" method="GET" action="{{ route('admin.news.index') }}">
        <div class="col-12 col-md-4">
            <label class="form-label small mb-1" for="filter-q">Tiêu đề</label>
            <input class="form-control" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-category">Chuyên mục</label>
            <select class="form-select" id="filter-category" name="chuyen-muc">
                <option value="">Tất cả</option>
                @foreach ($categoryLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['category'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="trang-thai">
                <option value="">Tất cả</option>
                @foreach ($statusFilters as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit">Lọc</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Ảnh</th>
                        <th scope="col">Tiêu đề</th>
                        <th scope="col" class="d-none d-md-table-cell">Chuyên mục</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php($cover = $item->images->first())
                        <tr>
                            <td class="d-none d-sm-table-cell">
                                @if ($cover)
                                    <img class="rounded news-thumb" src="{{ Storage::disk('public')->url($cover->path_thumb) }}"
                                         alt="{{ $cover->alt ?: $item->title }}" loading="lazy">
                                @else
                                    <span class="small text-muted">Chưa có ảnh</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->title }}</div>
                                <div class="small text-muted">
                                    {{ $item->author?->name }} · tạo {{ $item->created_at?->format('d/m/Y') }}
                                </div>
                                <div class="small d-md-none">{{ $categoryLabels[$item->category] ?? $item->category }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                {{ $categoryLabels[$item->category] ?? $item->category }}
                                @if ($item->is_featured)
                                    <span class="badge text-bg-warning ms-1">Nổi bật</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->published_at)
                                    <span class="badge text-bg-success">Đã công bố</span>
                                    <div class="small text-muted text-nowrap">{{ $item->published_at->format('d/m/Y H:i') }}</div>
                                @else
                                    <span class="badge text-bg-secondary">Bản nháp</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.news.edit', $item) }}">Sửa</a>
                                <button type="button" class="btn btn-outline-danger btn-sm js-delete-news"
                                        data-url="{{ route('admin.news.destroy', $item) }}" data-title="{{ $item->title }}">Xóa</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Chưa có tin tức phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>

    {{-- Modal xác nhận xóa (GT 5.3.4); JS gán action cho form --}}
    <div class="modal fade" id="delete-news-modal" tabindex="-1" aria-labelledby="delete-news-title" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="delete-news-title">Xóa tin tức</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Xóa tin <strong class="js-delete-title"></strong>?</p>
                    <p class="small text-muted mb-0">Ảnh bìa cũng bị xóa. Không thể hoàn tác.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/admin/news.js')
@endpush
