@props(['name', 'label', 'url' => null, 'help' => 'JPG, PNG ou WEBP · 2 Mo maximum', 'previewId' => null, 'settingsPreview' => false, 'contain' => false])
@php
    $inputId = $attributes->get('id', 'upload-'.str_replace(['[', ']'], ['-', ''], $name));
    $imageId = $previewId ?? $inputId.'-preview';
@endphp
<div class="sgi-upload-field">
    <label class="sgi-field-label" for="{{ $inputId }}">{{ $label }} @if($attributes->get('required'))<span class="text-danger" aria-hidden="true">*</span>@endif</label>
    <div class="sgi-image-preview {{ $contain ? 'sgi-image-preview--contain' : '' }}">
        <img id="{{ $imageId }}" @if($url) src="{{ $url }}" @endif alt="Aperçu : {{ $label }}" class="{{ $url ? '' : 'hidden' }}" @if($settingsPreview) data-settings-preview="{{ $name }}" @endif>
        @if(!$url)<span class="sgi-image-empty" aria-hidden="true"><i class="fas fa-image"></i><span>Aperçu de l’image</span></span>@endif
    </div>
    <input id="{{ $inputId }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="sgi-file-input @error($name) is-invalid @enderror" aria-describedby="{{ $inputId }}-help" @unless($settingsPreview) data-preview="#{{ $imageId }}" @endunless {{ $attributes->except(['id', 'class']) }}>
    <small id="{{ $inputId }}-help" class="sgi-field-help">{{ $help }}</small>
    @error($name)<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
</div>
