@props(['name','label'=>null,'value'=>null,'rows'=>5])
@php $fieldId = $attributes->get('id', 'field-'.str_replace(['[',']'], ['-',''], $name)); @endphp
<div class="form-group sgi-field">
<label for="{{ $fieldId }}">{{ $label ?? ucfirst($name) }} @if($attributes->has('required'))<span class="text-danger" aria-hidden="true">*</span>@endif</label>
<textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->except('id')->class(['form-control','is-invalid'=>$errors->has($name)]) }} @error($name) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @enderror>{{ old($name,$value) }}</textarea>
@error($name)<div id="{{ $fieldId }}-error" class="invalid-feedback">{{ $message }}</div>@enderror
</div>