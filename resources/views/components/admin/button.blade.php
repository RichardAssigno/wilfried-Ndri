@props(['href'=>null,'variant'=>'primary','type'=>'button'])
@php $style=match($variant){'danger'=>'btn-outline-danger','light'=>'btn-light',default=>'btn-primary'}; @endphp
@if($href)<a href="{{ $href }}" {{ $attributes->merge(['class'=>'btn '.$style]) }}>{{ $slot }}</a>@else<button type="{{ $type }}" {{ $attributes->merge(['class'=>'btn '.$style]) }}>{{ $slot }}</button>@endif