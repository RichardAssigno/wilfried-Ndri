@props(['href' => null, 'variant' => 'primary', 'type' => 'button', 'icon' => null])
@php $style = match($variant) { 'danger' => 'btn-outline-danger', 'light' => 'btn-light', default => 'btn-primary' }; @endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->class(['btn', $style, 'sgi-button']) }}>@if($icon)<i class="fas {{ $icon }}" aria-hidden="true"></i>@endif{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class(['btn', $style, 'sgi-button']) }}>@if($icon)<i class="fas {{ $icon }}" aria-hidden="true"></i>@endif{{ $slot }}</button>
@endif
