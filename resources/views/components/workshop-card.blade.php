@props(['workshop'])

<article class="workshop-card">
    <a class="workshop-card__image-link" href="{{ route('workshops.show', ['workshop' => $workshop->slug]) }}" aria-label="Xem showroom {{ $workshop->name }}">
        <x-image :image="$workshop->images->first()" size="thumb" :alt="'Ảnh xưởng '.$workshop->name" />
    </a>
    <div class="workshop-card__body">
        <span class="workshop-card__status {{ $workshop->is_open_for_visit ? 'workshop-card__status--open' : '' }}">{{ $workshop->is_open_for_visit ? 'Đang mở cửa' : 'Đang đóng cửa' }}</span>
        <h2 class="workshop-card__title"><a href="{{ route('workshops.show', ['workshop' => $workshop->slug]) }}">{{ $workshop->name }}</a></h2>
        <p class="workshop-card__intro">{{ $workshop->short_intro }}</p>
        <a class="workshop-card__link" href="{{ route('workshops.show', ['workshop' => $workshop->slug]) }}">Ghé thăm xưởng <span aria-hidden="true">→</span></a>
    </div>
</article>
