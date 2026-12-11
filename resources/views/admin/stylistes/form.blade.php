@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier le styliste' : 'Ajouter un styliste')
@section('content')
<form data-admin-form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.stylistes.update', $item) : route('admin.stylistes.store') }}" class="sgi-form sgi-content-form sgi-styliste-form" data-modal-title="{{ $item->exists ? 'Modifier le styliste' : 'Ajouter un styliste' }}" data-modal-description="{{ $item->exists ? $item->nom.' · Présentation sur la page À propos' : 'Renseignez son identité, son histoire et son univers créatif.' }}" data-modal-icon="fa-user">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <div class="sgi-order-summary" aria-label="Résumé du profil">
        <div class="sgi-order-summary-item"><span class="sgi-order-summary-icon"><i class="fas fa-user" aria-hidden="true"></i></span><div><small>Profil</small><strong>{{ $item->exists ? $item->nom : 'Nouveau styliste' }}</strong></div></div>
        <div class="sgi-order-summary-item"><span class="sgi-order-summary-icon"><i class="fas fa-sort-numeric-down" aria-hidden="true"></i></span><div><small>{{ $item->exists ? 'Ordre actuel' : 'Affichage' }}</small><strong>{{ $item->exists ? $item->ordre : 'À organiser' }}</strong></div></div>
        <div class="sgi-order-summary-item"><span class="sgi-order-summary-icon"><i class="fas fa-eye" aria-hidden="true"></i></span><div><small>{{ $item->exists ? 'Statut actuel' : 'Publication' }}</small>@if($item->exists)<x-admin.badge :status="$item->statut"/>@else<strong>À définir</strong>@endif</div></div>
    </div>
    <div class="sgi-order-layout">
        <div class="sgi-order-stack">
            <section class="sgi-order-card sgi-order-card--client" aria-labelledby="styliste-identity-title">
                <header class="sgi-order-heading"><span><i class="fas fa-user" aria-hidden="true"></i></span><div><h2 id="styliste-identity-title">Identité du styliste</h2><p>Les informations présentées sur la vitrine.</p></div></header>
                <div class="sgi-content-fields sgi-form-grid sgi-form-grid--two">
                    <x-admin.input name="nom" label="Nom complet" :value="$item->nom" maxlength="150" required autofocus/>
                    <x-admin.input name="fonction" label="Fonction / titre" :value="$item->fonction" maxlength="180" placeholder="Styliste-modéliste"/>
                    <div class="sgi-grid-full"><x-admin.input name="localisation" label="Ville / pays" :value="$item->localisation" maxlength="180" placeholder="Abidjan, Côte d’Ivoire"/></div>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="styliste-history-title">
                <header class="sgi-order-heading"><span><i class="fas fa-feather-alt" aria-hidden="true"></i></span><div><h2 id="styliste-history-title">Présentation et histoire</h2><p>Son parcours et sa démarche de création.</p></div></header>
                <div class="sgi-content-fields sgi-form-grid">
                    <x-admin.textarea name="presentation" label="Présentation courte" :value="$item->presentation" rows="3" maxlength="1200" help="Une introduction affichée sous son nom."/>
                    <x-admin.textarea name="histoire" label="Son histoire" :value="$item->histoire" rows="8" maxlength="20000" help="Séparez les paragraphes par une ligne vide." required/>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="styliste-universe-title">
                <header class="sgi-order-heading"><span><i class="fas fa-cut" aria-hidden="true"></i></span><div><h2 id="styliste-universe-title">Univers et spécialités</h2><p>Ses savoir-faire et les mots qui définissent sa signature.</p></div></header>
                <div class="sgi-content-fields sgi-form-grid">
                    <x-admin.textarea name="specialites" label="Spécialités" :value="$item->specialites" rows="4" maxlength="2000" help="Une spécialité par ligne : sur mesure, cérémonie, modélisme…"/>
                    <x-admin.textarea name="citation" label="Citation personnelle" :value="$item->citation" rows="3" maxlength="500" help="Facultative. Utilisez une citation réellement prononcée par le styliste."/>
                </div>
            </section>
        </div>
        <aside class="sgi-order-stack" aria-label="Portrait, publication et liens">
            <section class="sgi-order-card" aria-labelledby="styliste-portrait-title">
                <header class="sgi-order-heading"><span><i class="fas fa-camera" aria-hidden="true"></i></span><div><h2 id="styliste-portrait-title">Portrait</h2><p>Une photo du styliste, facultative.</p></div></header>
                <div class="sgi-content-fields"><x-admin.upload name="photo" label="Photo du styliste" :url="\App\Support\PublicMedia::url($item->photo)"/>@if($item->photo)<label class="sgi-styliste-remove"><input type="checkbox" name="retirer_photo" value="1">Retirer la photo actuelle</label>@endif</div>
            </section>
            <section class="sgi-order-card" aria-labelledby="styliste-publication-title">
                <header class="sgi-order-heading"><span><i class="fas fa-eye" aria-hidden="true"></i></span><div><h2 id="styliste-publication-title">Publication</h2><p>Visibilité et ordre sur la page À propos.</p></div></header>
                <div class="sgi-content-fields sgi-form-grid">
                    <x-admin.input name="ordre" label="Ordre d’affichage" type="number" :value="$item->ordre ?? 0" min="0" max="1000000" step="1" help="Les plus petites valeurs apparaissent en premier." required/>
                    <x-admin.switch name="statut" label="Profil actif" description="Visible sur la vitrine lorsque cette option est activée." :checked="$item->exists ? $item->statut : true"/>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="styliste-links-title">
                <header class="sgi-order-heading"><span><i class="fas fa-link" aria-hidden="true"></i></span><div><h2 id="styliste-links-title">Liens publics</h2><p>Facultatifs, affichés avec le profil.</p></div></header>
                <div class="sgi-content-fields sgi-form-grid">
                    <x-admin.input name="instagram" label="Instagram" type="url" :value="$item->instagram" maxlength="2048" placeholder="https://www.instagram.com/…"/>
                    <x-admin.input name="site_web" label="Site web" type="url" :value="$item->site_web" maxlength="2048" placeholder="https://…"/>
                </div>
            </section>
        </aside>
    </div>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.stylistes.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@endsection
