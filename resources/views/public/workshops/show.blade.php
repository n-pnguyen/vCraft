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
            <x-image :image="$workshop->images->first()" size="medium" sizes="100vw" :alt="'Ảnh xưởng '.$workshop->name" />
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
            <a href="#visit-title">Trải nghiệm</a><a href="#duong-di">Đường đi</a>
        </nav>
        <div id="cau-chuyen" class="workshop-showroom__content">
            <section aria-labelledby="story-title"><h2 id="story-title">Câu chuyện xưởng</h2>@if ($workshop->images->get(1))
                <x-image class="story-photo" :image="$workshop->images->get(1)" size="medium" :alt="$workshop->name" />
            @endif
            <p class="workshop-showroom__story">{{ $workshop->family_history }}</p></section>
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
        <dialog class="gallery-dialog"><form method="dialog">@csrf<button class="btn">Đóng</button></form><img alt="" loading="lazy"></dialog>
        @if ($workshop->video_url && preg_match('~^https://(?:www\.)?(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})(?:[?&#]|$)~', $workshop->video_url, $match))
            <iframe class="workshop-film" loading="lazy" title="Video tại {{ $workshop->name }}" src="https://www.youtube-nocookie.com/embed/{{ $match[1] }}" allowfullscreen></iframe>
        @endif
        @if (is_file(public_path('audio/'.$workshop->slug.'.mp3')))
            <p>Lời kể nghệ nhân</p>
            <audio controls preload="none" src="{{ asset('audio/'.$workshop->slug.'.mp3') }}"></audio>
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
                    @if (Str::endsWith(strtolower($certificate->file_path), '.pdf'))
                        <object type="application/pdf" data="{{ Storage::disk('public')->url($certificate->file_path) }}" aria-label="{{ $certificate->title }}" width="100%" height="480">Mở liên kết phía trên để xem PDF.</object>
                    @endif
                @endforeach
            </section>
        @endif
        <section id="duong-di">
            <h2>Đường đi</h2><p>{{ $workshop->address }}</p>
            @if ($workshop->latitude !== null && $workshop->longitude !== null)
                <div id="workshop-map" data-position="{{ $workshop->latitude }},{{ $workshop->longitude }}"></div>
                <a class="btn" id="directions" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ $workshop->latitude }},{{ $workshop->longitude }}">Chỉ đường</a>
            @endif
        </section>
    </article>
@endsection
@push('scripts')
    @vite('resources/js/pages/showroom.js')
@endpush
