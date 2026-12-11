@props(['name','label'=>null,'help'=>null])
@php
$fieldId = $attributes->get('id', 'field-'.str_replace(['[',']','.'], ['-','','-'], $name));
$errorKey = preg_replace('/\[([^\]]+)\]/', '.$1', $name);
$describedBy = trim(($help ? $fieldId.'-help ' : '').($errors->has($errorKey) ? $fieldId.'-error' : ''));
@endphp
<div class="form-group sgi-field">
<label for="{{ $fieldId }}">{{ $label ?? ucfirst($name) }} @if($attributes->has('required'))<span class="text-danger" aria-hidden="true">*</span>@endif</label>
<select id="{{ $fieldId }}" name="{{ $name }}" data-admin-select {{ $attributes->except('id')->class(['form-control','sgi-control','is-invalid'=>$errors->has($errorKey)]) }} @if($describedBy) aria-describedby="{{ $describedBy }}" @endif @error($errorKey) aria-invalid="true" @enderror>{{ $slot }}</select>
@if($help)<small id="{{ $fieldId }}-help" class="sgi-field-help">{{ $help }}</small>@endif
@error($errorKey)<div id="{{ $fieldId }}-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>