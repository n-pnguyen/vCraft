@props(['image' => null, 'size' => 'thumb', 'alt' => '', 'class' => '', 'sizes' => '(max-width: 600px) 100vw, (max-width: 900px) 50vw, 33vw'])

@php
    $size = in_array($size, ['thumb', 'medium', 'large'], true) ? $size : 'thumb';
    $path = $image?->{'path_'.$size};
    $srcset = [];
    if ($image && $image->width > 0 && $image->height > 0) {
        $longest = max($image->width, $image->height);
        foreach (['thumb' => 400, 'medium' => 800, 'large' => 1600] as $variant => $maxSize) {
            $variantPath = $image->{'path_'.$variant};
            $width = max(1, (int) round($image->width * min(1, $maxSize / $longest)));
            if ($variantPath) $srcset[$width] = Storage::disk('public')->url($variantPath).' '.$width.'w';
        }
    }
@endphp

@if ($path)
    <img {{ $attributes->class(['workshop-image', $class]) }} src="{{ Storage::disk('public')->url($path) }}"
         @if ($srcset && $size !== 'thumb') srcset="{{ implode(', ', $srcset) }}" sizes="{{ $sizes }}" @endif
         alt="{{ $alt ?: ($image->alt ?: 'Ảnh hộ sản xuất') }}" loading="lazy" width="{{ $image->width }}" height="{{ $image->height }}">
@else
    <div {{ $attributes->class(['workshop-image', 'workshop-image--placeholder', $class]) }} role="img" aria-label="{{ $alt ?: 'Chưa có ảnh hộ sản xuất' }}"><span>Ảnh xưởng đang được cập nhật</span></div>
@endif
