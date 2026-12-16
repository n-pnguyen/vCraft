@extends('layouts.public')
@section('title', 'Tìm kiếm | vCraft')
@push('styles')
    @vite(['resources/css/pages/workshops.css','resources/css/pages/catalog.css'])
@endpush
@section('content')
<section class="container catalog">
    <h1>Tìm kiếm</h1>
    @include('partials.search-box')
    @if ($results)
        <p>{{ $results->total() }} kết quả cho “{{ $term }}”</p>
        <div class="{{ $type === 'ho' ? 'workshop-directory__grid' : 'catalog-grid' }}">
            @forelse ($results as $item)
                @if ($type === 'ho')
                    <x-workshop-card :workshop="$item" />
                @else
                    <x-product-card :product="$item" />
                @endif
            @empty
                <p>Thử từ khóa ngắn hơn.</p>
            @endforelse
        </div>
        @if ($results->previousPageUrl())<a href="{{ $results->previousPageUrl() }}">Trang trước</a>@endif
        @if ($results->nextPageUrl())<a href="{{ $results->nextPageUrl() }}">Trang sau</a>@endif
    @endif
</section>
@endsection
