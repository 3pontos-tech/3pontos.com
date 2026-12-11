{{--
    Section title revealed word by word (.sx in the page CSS). The animated words are hidden from screen
    readers, which read the visually hidden copy of the full text instead.
--}}
@props(['text'])
@php
    $words = collect(explode(' ', $text))
        ->map(fn (string $word, int $index): string => '<span class="wd"><span style="--i: '.$index.'">'.e($word).'</span></span>')
        ->implode(' ');
@endphp
<h2 class="h2 sx" {{ $attributes }}><span aria-hidden="true">{!! $words !!}</span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">{{ $text }}</span></h2>
