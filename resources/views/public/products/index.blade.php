@extends('layouts.public')
@section('title', 'Sản phẩm gốm | vCraft')
@section('description', 'Khám phá sản phẩm gốm từ các hộ sản xuất Bát Tràng.')
@push('styles') @vite('resources/css/pages/catalog.css') @endpush
@push('scripts') @vite('resources/js/pages/catalog.js') @endpush
@section('content')
<div class="container catalog" data-ajax-url="{{ route('ajax.products.index') }}">
    <header class="catalog__header"><p class="catalog__eyebrow">TỪ ĐẤT, QUA LỬA, THÀNH GỐM</p><h1>Khám phá sản phẩm</h1><p>Tìm một món gốm mang dấu ấn của những người thợ Bát Tràng.</p></header>
    <div class="catalog__layout"><form class="catalog-filter" method="GET" action="{{ route('products.index') }}">
        <h2>Bộ lọc</h2>
        <fieldset><legend>Danh mục</legend><label><input type="radio" name="danh-muc" value="" @checked(empty($filters['danh-muc']))> Tất cả</label>@foreach ($categories as $category)<label><input type="radio" name="danh-muc" value="{{ $category->slug }}" @checked(($filters['danh-muc'] ?? '') === $category->slug)> {{ $category->name }}</label>@endforeach</fieldset>
        <label for="filter-workshop">Hộ sản xuất</label><select id="filter-workshop" name="ho"><option value="">Tất cả hộ</option>@foreach ($workshops as $workshop)<option value="{{ $workshop->slug }}" @selected(($filters['ho'] ?? '') === $workshop->slug)>{{ $workshop->name }}</option>@endforeach</select>
        <label for="filter-min">Giá từ (đ)</label><input id="filter-min" type="number" min="0" name="gia-tu" value="{{ $filters['gia-tu'] ?? '' }}">
        <label for="filter-max">Giá đến (đ)</label><input id="filter-max" type="number" min="0" name="gia-den" value="{{ $filters['gia-den'] ?? '' }}">
        <label><input type="checkbox" name="doc-ban" value="1" @checked(!empty($filters['doc-ban']))> Chỉ sản phẩm độc bản</label>
        <label for="filter-sort">Sắp xếp</label><select id="filter-sort" name="sap-xep"><option value="moi-nhat" @selected(($filters['sap-xep'] ?? 'moi-nhat') === 'moi-nhat')>Mới nhất</option><option value="gia-tang" @selected(($filters['sap-xep'] ?? '') === 'gia-tang')>Giá tăng dần</option><option value="gia-giam" @selected(($filters['sap-xep'] ?? '') === 'gia-giam')>Giá giảm dần</option></select>
        @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <button type="submit">Áp dụng</button><a href="{{ route('products.index') }}">Xóa bộ lọc</a>
    </form><section aria-label="Danh sách sản phẩm"><p class="catalog__count">{{ $products->total() }} sản phẩm</p>@if ($products->isEmpty())<p>Không tìm thấy sản phẩm phù hợp.</p>@else<div data-product-results>@include('partials.product-grid')</div>@endif</section></div>
</div>
@endsection
