@extends('admin.layouts.app')
@section('title', 'Paramètres du site')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="sgi-form" data-settings-form>
    @csrf
    <div class="sgi-upload-progress" data-settings-status role="status" aria-live="polite" hidden></div>
    <div class="sgi-form-layout">
        <div class="sgi-form-stack">
            @foreach([
                ['Identité du site', 'Le nom et les textes qui présentent votre maison.', 'fa-pen', ['site_name', 'slogan', 'short_description']],
                ['Coordonnées & réseaux', 'Les moyens de vous contacter et de suivre votre actualité.', 'fa-address-book', ['whatsapp', 'contact_email', 'address', 'instagram', 'zaady_instagram']],
                ['Présentation', 'Les textes affichés sur la vitrine.', 'fa-align-left', ['about_text', 'victory_text']],
            ] as [$title, $description, $icon, $keys])
                <x-admin.form-section :title="$title" :description="$description" :icon="$icon">
                    @foreach($keys as $key)
                        @php $value = $settings->get($key)?->value; @endphp
                        @if(in_array($key, ['short_description', 'about_text', 'victory_text']))
                            <x-admin.textarea name="values[{{ $key }}]" :label="$fields[$key]" :value="$value" rows="4"/>
                        @else
                            <x-admin.input name="values[{{ $key }}]" :label="$fields[$key]" :value="$value"/>
                        @endif
                    @endforeach
                </x-admin.form-section>
            @endforeach
        </div>
        <div class="sgi-form-stack">
            <x-admin.form-section title="Logo du site" description="Un logo partagé par la vitrine, l’administration et le favicon." icon="fa-image">
                <x-admin.upload name="logo" id="settings-logo" label="Logo" :url="\App\Support\PublicMedia::url($settings->get('logo')?->value)" preview-id="settings-logo-preview" :settings-preview="true" :contain="true"/>
            </x-admin.form-section>
            <x-admin.form-section title="Image principale" description="Le visuel affiché à l’accueil de la vitrine." icon="fa-camera">
                <x-admin.upload name="hero_image" id="settings-hero_image" label="Image hero" :url="\App\Support\PublicMedia::url($settings->get('hero_image')?->value)" preview-id="settings-hero_image-preview" :settings-preview="true"/>
            </x-admin.form-section>
        </div>
    </div>
    <div class="sgi-form-actions"><x-admin.button type="submit" icon="fa-save">Enregistrer les paramètres</x-admin.button></div>
</form>
@endsection
@push('scripts')
    <script src="{{ asset('admin-sgi/settings.js') }}?v={{ filemtime(public_path('admin-sgi/settings.js')) }}" defer></script>
@endpush
