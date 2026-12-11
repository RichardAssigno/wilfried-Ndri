@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier la section' : 'Nouvelle section')
@section('content')
<form data-admin-form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.about-sections.update', $item) : route('admin.about-sections.store') }}" class="sgi-form sgi-content-form" data-modal-title="{{ $item->exists ? 'Modifier la section' : 'Nouvelle section' }}" data-modal-description="{{ $item->exists ? $item->titre.' · Page À propos' : 'Présentez la maison, son histoire et son savoir-faire.' }}" data-modal-icon="fa-align-left">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <div class="sgi-order-summary" aria-label="Résumé de la section">
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-align-left" aria-hidden="true"></i></span>
            <div><small>Section</small><strong>{{ $item->exists ? '#'.$item->id : 'Nouvelle section' }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-sort-numeric-down" aria-hidden="true"></i></span>
            <div><small>{{ $item->exists ? 'Ordre actuel' : 'Affichage' }}</small><strong>{{ $item->exists ? $item->ordre : 'À organiser' }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-eye" aria-hidden="true"></i></span>
            <div><small>{{ $item->exists ? 'Statut actuel' : 'Publication' }}</small>@if($item->exists)<x-admin.badge :status="$item->statut"/>@else<strong>À définir</strong>@endif</div>
        </div>
    </div>
    <div class="sgi-order-layout">
        <div class="sgi-order-stack">
            <section class="sgi-order-card sgi-order-card--client" aria-labelledby="about-information-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-heading" aria-hidden="true"></i></span>
                    <div><h2 id="about-information-title">Informations de la section</h2><p>Le titre et sa place sur la page À propos.</p></div>
                </header>
                <div class="sgi-content-fields sgi-form-grid sgi-form-grid--two">
                    <x-admin.input name="titre" label="Titre" :value="$item->titre" maxlength="180" required autofocus/>
                    <x-admin.input name="ordre" label="Ordre d’affichage" type="number" :value="$item->ordre ?? 0" min="0" step="1" help="Les valeurs les plus petites s’affichent en premier." required/>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="about-content-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-align-left" aria-hidden="true"></i></span>
                    <div><h2 id="about-content-title">Texte de présentation</h2><p>Le contenu qui raconte votre maison et son savoir-faire.</p></div>
                </header>
                <div class="sgi-content-fields">
                    <x-admin.textarea name="contenu" label="Contenu de la section" :value="$item->contenu" rows="7" required/>
                </div>
            </section>
        </div>
        <aside class="sgi-order-stack" aria-label="Illustration et publication">
            <section class="sgi-order-card" aria-labelledby="about-image-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-image" aria-hidden="true"></i></span>
                    <div><h2 id="about-image-title">Illustration</h2><p>Une image facultative pour accompagner votre texte.</p></div>
                </header>
                <div class="sgi-content-fields"><x-admin.upload name="image" label="Image de la section" :url="\App\Support\PublicMedia::url($item->image)"/></div>
            </section>
            <section class="sgi-order-card" aria-labelledby="about-publication-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-eye" aria-hidden="true"></i></span>
                    <div><h2 id="about-publication-title">Publication</h2><p>Gérez la visibilité de cette section.</p></div>
                </header>
                <div class="sgi-content-fields"><x-admin.switch name="statut" label="Section active" description="Affichée sur la page À propos lorsque cette option est activée." :checked="$item->exists ? $item->statut : true"/></div>
            </section>
        </aside>
    </div>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.about-sections.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@endsection
