@props(['name', 'label', 'description' => null, 'checked' => false])
<label class="sgi-switch">
    <span class="sgi-switch-copy"><strong>{{ $label }}</strong>@if($description)<small>{{ $description }}</small>@endif</span>
    <input type="checkbox" name="{{ $name }}" value="1" role="switch" @checked(old($name, $checked)) {{ $attributes }}>
</label>
