@extends('layouts.admin')

@section('title', 'Kiểm duyệt | Quản trị vCraft')

@section('content')
    <h1 class="h3 mb-3">Kiểm duyệt sản phẩm và lô</h1>
    @if (session('status')) <div class="alert alert-success" role="status">{{ session('status') }}</div> @endif
    <nav class="nav nav-tabs mb-3" aria-label="Loại nội dung">
        <a class="nav-link {{ $type === 'san-pham' ? 'active' : '' }}" href="{{ route('admin.moderation.index', ['type' => 'san-pham']) }}">Sản phẩm</a>
        <a class="nav-link {{ $type === 'lo' ? 'active' : '' }}" href="{{ route('admin.moderation.index', ['type' => 'lo']) }}">Lô sản xuất</a>
    </nav>
    <form method="GET" action="{{ route('admin.moderation.index') }}" class="d-flex gap-2 mb-3">
        <input type="hidden" name="type" value="{{ $type }}">
        <label class="visually-hidden" for="moderation-search">Tìm theo tên hoặc mã</label>
        <input class="form-control" id="moderation-search" name="q" value="{{ $keyword }}" placeholder="Tìm theo tên hoặc mã">
        <button class="btn btn-primary" type="submit">Tìm</button>
    </form>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Tên</th><th>Mã</th><th>Hộ</th><th>Trạng thái kiểm duyệt</th><th>Thao tác</th></tr></thead>
        <tbody>
        @forelse ($items as $item)
            <tr><td>{{ $item->name }}</td><td>{{ $type === 'lo' ? $item->code : $item->slug }}</td><td>{{ $item->workshop?->name }}</td>
                <td>{{ $item->hidden_by_admin ? 'Đã ẩn' : 'Không bị ẩn' }}</td><td>
                    <form method="POST" action="{{ route($item->hidden_by_admin ? 'admin.moderation.unhide' : 'admin.moderation.hide', ['type' => $type, 'id' => $item->id]) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm {{ $item->hidden_by_admin ? 'btn-outline-success' : 'btn-outline-danger' }}" type="submit">{{ $item->hidden_by_admin ? 'Hiện' : 'Ẩn' }}</button>
                    </form>
                </td></tr>
        @empty <tr><td colspan="5">Không có nội dung phù hợp.</td></tr> @endforelse
        </tbody>
    </table></div>
    {{ $items->links('pagination::bootstrap-5') }}
@endsection
