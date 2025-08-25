@props([
    'image' => '', // Базовое имя изображения без расширения
    'alt' => '',
    'width' => 1920,
    'height' => 1080,
    'loading' => 'lazy',
    'priority' => false, // Для критических изображений above the fold
    'sizes' => [
        'mobile' => ['width' => 640, 'width2x' => 1280, 'media' => '(max-width: 640px)'],
        'tablet' => ['width' => 1024, 'width2x' => 2048, 'media' => '(max-width: 1024px)'],
        'desktop' => ['width' => 1920, 'width2x' => 3840, 'media' => null],
    ],
    'formats' => ['webp'], // Можно расширить: ['avif', 'webp']
    'extension' => 'png', // Расширение оригинального файла
    'class' => '',
])

@php
    $loadingAttr = $priority ? 'eager' : $loading;
    $fetchPriority = $priority ? 'high' : 'auto';
@endphp

<picture {{ $attributes->merge(['class' => $class]) }}>
    @foreach($formats as $format)
        @foreach($sizes as $sizeName => $sizeConfig)
            <source 
                type="image/{{ $format }}"
                @if($sizeConfig['media']) media="{{ $sizeConfig['media'] }}" @endif
                srcset="{{ Vite::image("{$image}-{$sizeConfig['width']}.{$format}") }} 1x,
                        {{ Vite::image("{$image}-{$sizeConfig['width2x']}.{$format}") }} 2x">
        @endforeach
    @endforeach
    
    <!-- Fallback для старых браузеров -->
    <img 
        src="{{ Vite::image("{$image}.{$extension}") }}" 
        alt="{{ $alt }}"
        loading="{{ $loadingAttr }}"
        fetchpriority="{{ $fetchPriority }}"
        decoding="async"
        width="{{ $width }}"
        height="{{ $height }}"
        {{ $attributes->whereStartsWith('data-') }}>
</picture>