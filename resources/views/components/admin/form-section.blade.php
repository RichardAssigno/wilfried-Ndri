@props(['title' => null, 'description' => null, 'icon' => null])
<section {{ $attributes->class(['sgi-form-section']) }}>
    @if($title)
        <header class="sgi-section-heading">
            @if($icon)<span class="sgi-section-icon" aria-hidden="true"><i class="fas {{ $icon }}"></i></span>@endif
            <div><h2>{{ $title }}</h2>@if($description)<p>{{ $description }}</p>@endif</div>
        </header>
    @endif
    <div class="sgi-section-body">{{ $slot }}</div>
</section>
