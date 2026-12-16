@push('styles')
    @vite('resources/css/pages/news.css')
@endpush
<div class="news-grid">
    @forelse ($items as $item)
        <article class="card">
            @if ($item->images->first())
                <x-image :image="$item->images->first()" size="thumb" :alt="$item->title" />
            @endif
            <div class="card__body">
                <small>{{ \App\Services\PublicNewsService::LABELS[$item->category] }} · {{ $item->published_at->format('d/m/Y') }}</small>
                <h2><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h2>
                <p>{{ $item->summary }}</p>
            </div>
        </article>
    @empty
        <p>Chưa có tin mới. Mời bạn quay lại sau.</p>
    @endforelse
</div>
