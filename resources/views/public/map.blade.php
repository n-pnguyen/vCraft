@extends('layouts.public')

@section('title', 'Bản đồ xưởng gốm Bát Tràng | vCraft')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')
    <section class="home-map home-map--full" aria-labelledby="map-title">
        <div class="home-map__intro">
            <h1 id="map-title">Bản đồ xưởng gốm Bát Tràng</h1>
            <p class="home-map__lead">Chọn một ghim để xem giờ mở cửa và ghé showroom của hộ sản xuất.</p>
            <button class="home-map__intro-toggle" type="button" aria-expanded="true">Thu gọn <span aria-hidden="true">↗</span></button>
        </div>
        @include('partials.workshop-map')
    </section>
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush
