@extends('layouts.public')

@section('title', $workshop->name.' | vCraft')
@section('description', $workshop->short_intro)

@push('styles')
    @vite(['resources/css/pages/workshops.css', 'resources/css/pages/catalog.css'])
@endpush

@section('content')
    <article class="container workshop-showroom">
        <a class="workshop-showroom__back" href="{{ route('workshops.index') }}">← Tất cả hộ sản xuất</a>
        <div class="workshop-showroom__hero">
            <x-image :image="$workshop->images->first()" size="large" sizes="(max-width: 900px) 100vw, 50vw" :alt="'Ảnh xưởng '.$workshop->name" />
            <div class="workshop-showroom__heading">
                <span class="workshop-card__status {{ $workshop->is_open_for_visit ? 'workshop-card__status--open' : '' }}">{{ $workshop->is_open_for_visit ? 'Đang mở cửa' : 'Đang đóng cửa' }}</span>
                <h1>{{ $workshop->name }}</h1>
                <p>{{ $workshop->short_intro }}</p>
                @if (!auth()->check() || auth()->user()->role === \App\Models\User::ROLE_BUYER)
                    <a class="btn" href="{{ route('buyer.quotes.create', ['ho' => $workshop->slug]) }}">Đặt hàng trực tiếp với hộ này</a>
                @endif
            </div>
        </div>
        <nav class="showroom-nav" aria-label="Khám phá xưởng">
            <a href="#cau-chuyen">Câu chuyện</a>
            @if ($workshop->images->count() > 1)<a href="#xuong">Ảnh xưởng</a>@endif
            <a href="#san-pham">Sản phẩm</a>
            <a href="#bai-viet">Bài viết</a>
            <a href="#lo">Lô sản xuất</a>
            @if ($workshop->certificates->isNotEmpty())<a href="#chung-nhan">Chứng nhận</a>@endif
            <a href="#visit-title">Ghé thăm</a>
        </nav>
        <div id="cau-chuyen" class="workshop-showroom__content">
            <section aria-labelledby="story-title"><h2 id="story-title">Câu chuyện xưởng</h2><p class="workshop-showroom__story">{{ $workshop->family_history }}</p></section>
            <section aria-labelledby="visit-title"><h2 id="visit-title">Ghé thăm xưởng</h2><dl><dt>Địa chỉ</dt><dd>{{ $workshop->address }}</dd><dt>Giờ mở cửa</dt><dd>{{ $workshop->opening_hours ?: 'Chưa cập nhật' }}</dd>@if ($workshop->experience_info)<dt>Trải nghiệm</dt><dd>{{ $workshop->experience_info }}</dd>@endif</dl></section>
        </div>

        @if ($workshop->images->count() > 1)
            <section id="xuong"><h2>Trong xưởng</h2>
                <div class="showroom-gallery">
                    @foreach ($workshop->images->skip(1) as $image)
                        <a href="{{ Storage::disk('public')->url($image->path_large) }}">
                            <x-image :image="$image" size="medium" :alt="$image->alt ?: $workshop->name" />
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
        <section id="san-pham">
            <h2>Sản phẩm của xưởng</h2>
            <div class="catalog-grid">
                @forelse ($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <p>Xưởng chưa trưng bày sản phẩm.</p>
                @endforelse
            </div>
            @include('public.workshops.pager', ['items' => $products, 'label' => 'sản phẩm'])
        </section>
            <section id="bai-viet" class="workshop-showroom__posts" aria-labelledby="posts-title">
                <h2 id="posts-title">Chuyện nghề từ xưởng</h2>
                <div class="workshop-showroom__post-grid">
                    @forelse ($posts as $post)
                        <article class="card workshop-post-card">
                            <x-image :image="$post->images->first()" size="thumb" :alt="$post->title" />
                            <div class="card__body">
                                <h3 class="card__title"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                                @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
                            </div>
                        </article>
                    @empty
                        <p>Xưởng chưa đăng bài viết.</p>
                    @endforelse
                </div>
                @include('public.workshops.pager', ['items' => $posts, 'label' => 'bài viết'])
            </section>
        <section id="lo">
            <h2>Lô sản xuất</h2>
            @forelse ($lots as $lot)
                <a class="showroom-lot" href="{{ route('trace.lot', $lot->qr_token) }}">
                    <strong>{{ $lot->code }} · {{ $lot->name }}</strong><span>Xem hành trình →</span>
                </a>
            @empty
                <p>Chưa có lô công khai.</p>
            @endforelse
            @include('public.workshops.pager', ['items' => $lots, 'label' => 'lô sản xuất'])
        </section>
        @if ($workshop->certificates->isNotEmpty())
            <section id="chung-nhan"><h2>Chứng nhận</h2>
                @foreach ($workshop->certificates as $certificate)
                    <p><a href="{{ Storage::disk('public')->url($certificate->file_path) }}">{{ $certificate->title }}</a> · {{ $certificate->issuer }}</p>
                @endforeach
            </section>
        @endif
    </article>
@endsection
