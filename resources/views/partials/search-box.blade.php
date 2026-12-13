@push('scripts')
    @vite('resources/js/pages/search.js')
@endpush
@push('styles')
    @vite('resources/css/pages/search.css')
@endpush
<form class="search-box" action="{{ route('search') }}" method="get" data-suggest="{{ route('ajax.suggest') }}">
    <select name="loai" aria-label="Tìm theo">
        <option value="san-pham">Sản phẩm</option>
        <option value="ho" @selected(($type ?? '') === 'ho')>Hộ sản xuất</option>
    </select>
    <input name="q" type="search" aria-label="Từ khóa" placeholder="Nhập tên cần tìm" required maxlength="100" autocomplete="off" value="{{ $term ?? '' }}">
    <button class="btn">Tìm</button>
    <div class="search-box__results" aria-live="polite"></div>
</form>
