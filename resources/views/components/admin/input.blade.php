@props(['name','label'=>null,'type'=>'text','value'=>null])
@php $fieldId = $attributes->get('id', 'field-'.str_replace(['[',']'], ['-',''], $name)); @endphp
<div class="form-group sgi-field">
<label for="{{ $fieldId }}">{{ $label ?? ucfirst($name) }} @if($attributes->has('required'))<span class="text-danger" aria-hidden="true">*</span>@endif</label>
<input id="{{ $fieldId }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($name,$value) }}" {{ $attributes->except('id')->class(['form-control','is-invalid'=>$errors->has($name)]) }} @error($name) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @enderror>
@error($name)<div id="{{ $fieldId }}-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>