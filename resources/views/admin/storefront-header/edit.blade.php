@extends('admin.layouts.app')
@section('title', 'En-tête de la vitrine')
@section('content')
<div class="sgi-header-intro">
    <div><h2>La première impression de votre maison</h2><p>Personnalisez la navigation et le grand bandeau de la page d’accueil.</p></div>
    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fas fa-external-link-alt" aria-hidden="true"></i> Voir la vitrine</a>
</div>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.storefront-header.update') }}" class="sgi-form sgi-header-form" data-header-form>
    @csrf
    <div class="sgi-upload-progress" data-header-status role="status" aria-live="polite" hidden></div>
    <div class="sgi-form-layout">
        <div class="sgi-form-stack">
            <x-admin.form-section title="Textes du bandeau" description="Le message qui accompagne votre création en grand format." icon="fa-align-left">
                <x-admin.input name="values[hero_eyebrow]" label="Texte au-dessus du titre" :value="$values['hero_eyebrow']" maxlength="180"/>
                <div class="sgi-header-fields">
                    <x-admin.input name="values[hero_title]" label="Titre principal" :value="$values['hero_title']" required maxlength="100"/>
                    <x-admin.input name="values[hero_title_accent]" label="Seconde ligne du titre (en italique)" :value="$values['hero_title_accent']" maxlength="180"/>
                </div>
                <x-admin.textarea name="values[hero_description]" label="Description" :value="$values['hero_description']" rows="3" maxlength="1200"/>
                <div class="sgi-header-fields">
                    <x-admin.input name="values[hero_footer_label]" label="Mention en bas du bandeau" :value="$values['hero_footer_label']" maxlength="180"/>
                    <x-admin.input name="values[hero_signature]" label="Signature / pays" :value="$values['hero_signature']" maxlength="180"/>
                </div>
                <input type="hidden" name="values[hero_show_year]" value="0">
                <label class="sgi-header-check"><input type="checkbox" name="values[hero_show_year]" value="1" @checked(old('values.hero_show_year', $values['hero_show_year']) == '1')> Afficher l’année actuelle à côté de la signature</label>
            </x-admin.form-section>
            <x-admin.form-section title="Boutons et défilement" description="Laissez un libellé vide pour masquer le bouton correspondant. Liens internes, ancres ou https://." icon="fa-mouse-pointer">
                @foreach(['hero_primary' => 'Bouton principal', 'hero_secondary' => 'Bouton secondaire', 'hero_scroll' => 'Lien de défilement'] as $prefix => $label)
                    <div class="sgi-header-fields">
                        <x-admin.input name="values[{{ $prefix }}_label]" :label="$label.' — libellé'" :value="$values[$prefix.'_label']" maxlength="180"/>
                        <x-admin.input name="values[{{ $prefix }}_url]" :label="$label.' — destination'" :value="$values[$prefix.'_url']" maxlength="2048"/>
                    </div>
                @endforeach
            </x-admin.form-section>
            <x-admin.form-section title="Navigation du site" description="Les liens de la barre supérieure, sur ordinateur et sur mobile. Un libellé vide masque le lien." icon="fa-bars">
                @foreach(['home' => 'Accueil', 'about' => 'À propos', 'collections' => 'Collections', 'contact' => 'Contact', 'cta' => 'Bouton de navigation'] as $key => $label)
                    <div class="sgi-header-fields">
                        <x-admin.input name="values[header_{{ $key }}_label]" :label="$label.' — libellé'" :value="$values['header_'.$key.'_label']" maxlength="180"/>
                        <x-admin.input name="values[header_{{ $key }}_url]" :label="$label.' — destination'" :value="$values['header_'.$key.'_url']" maxlength="2048"/>
                    </div>
                @endforeach
            </x-admin.form-section>
        </div>
        <div class="sgi-form-stack">
            <x-admin.form-section title="Média de l’en-tête" description="Les photos et vidéos restent disponibles dans votre médiathèque. Activez le média à afficher depuis la liste." icon="fa-photo-video">
                @if($values['hero_media_type'] === 'video')
                    <video class="sgi-header-preview" controls muted playsinline preload="metadata" src="{{ \App\Support\PublicMedia::url($values['hero_video']) }}"></video>
                @else
                    <img class="sgi-header-preview" src="{{ \App\Support\PublicMedia::url($values['hero_image']) }}" alt="Photo active de l’en-tête">
                @endif
                <a class="btn btn-primary sgi-media-library-link" href="{{ route('admin.header-media.index') }}"><i class="fas fa-photo-video" aria-hidden="true"></i> Gérer les photos et vidéos</a>
                <x-admin.input name="values[hero_video_label]" label="Libellé des commandes vidéo" :value="$values['hero_video_label']" maxlength="180"/>
            </x-admin.form-section>
            <x-admin.form-section title="Identité de la maison" description="Le nom et le logo sont partagés avec les paramètres généraux du site." icon="fa-gem">
                <x-admin.input name="values[site_name]" label="Nom du site" :value="$values['site_name'] ?? 'SOPHIS Officiel'" required maxlength="150"/>
                <x-admin.input name="values[header_brand_subtitle]" label="Sous-titre de la marque (sans logo)" :value="$values['header_brand_subtitle']" maxlength="180"/>
                @if(!empty($values['logo']))
                    <img class="sgi-header-logo" src="{{ \App\Support\PublicMedia::url($values['logo']) }}" alt="Logo actuel" data-header-preview="logo">
                    <label class="sgi-header-check"><input type="checkbox" name="remove_logo" value="1"> Retirer le logo et afficher le nom du site</label>
                @else
                    <img class="sgi-header-logo" alt="Aperçu du logo" data-header-preview="logo" hidden>
                @endif
                <x-admin.input type="file" name="logo" label="Remplacer le logo" accept="image/jpeg,image/png,image/webp" data-header-file data-max-mb="2" help="JPG, PNG ou WEBP, 2 Mo maximum."/>
            </x-admin.form-section>
        </div>
    </div>
    <div class="sgi-form-actions"><x-admin.button type="submit" icon="fa-save">Enregistrer l’en-tête</x-admin.button></div>
</form>
@endsection
