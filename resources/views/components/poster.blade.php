@props(['content', 'small' => false])
{{-- The title is set like a poster, and the picture covers it once it has loaded. --}}
<span {{ $attributes->class(['poster', 'poster--small' => $small]) }} aria-hidden="true">
    <span>{{ $small ? mb_substr($content->title, 0, 1) : $content->title }}</span>
    @if ($content->photo_url)
        <img src="{{ $content->photo_url }}" alt="" loading="lazy" onerror="this.remove()">
    @endif
</span>
