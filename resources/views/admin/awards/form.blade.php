@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier la récompense' : 'Nouvelle récompense')
@section('content')
<form data-admin-form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.awards.update', $item) : route('admin.awards.store') }}" class="sgi-form sgi-content-form" data-modal-title="{{ $item->exists ? 'Modifier la récompense' : 'Nouvelle récompense' }}" data-modal-description="{{ $item->exists ? $item->titre.' · '.$item->annee : 'Présentez la distinction reçue et l’événement associé.' }}" data-modal-icon="fa-trophy">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <div class="sgi-order-summary" aria-label="Résumé de la récompense">
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-trophy" aria-hidden="true"></i></span>
            <div><small>Récompense</small><strong>{{ $item->exists ? '#'.$item->id : 'Nouvelle distinction' }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
            <div><small>Année</small><strong>{{ $item->annee ?? now()->year }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-eye" aria-hidden="true"></i></span>
            <div><small>{{ $item->exists ? 'Statut actuel' : 'Publication' }}</small>@if($item->exists)<x-admin.badge :status="$item->statut"/>@else<strong>À définir</strong>@endif</div>
        </div>
    </div>
    <div class="sgi-order-layout">
        <div class="sgi-order-stack">
            <section class="sgi-order-card sgi-order-card--client" aria-labelledby="award-information-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-trophy" aria-hidden="true"></i></span>
                    <div><h2 id="award-information-title">Récompense et événement</h2><p>La distinction reçue, son année et son contexte.</p></div>
                </header>
                <div class="sgi-content-fields sgi-form-grid sgi-form-grid--two">
                    <x-admin.input name="titre" label="Titre de la récompense" :value="$item->titre" maxlength="180" required autofocus/>
                    <x-admin.input name="annee" label="Année" type="number" :value="$item->annee ?? now()->year" min="1900" max="2100" step="1" required/>
                    <div class="sgi-grid-full"><x-admin.input name="evenement" label="Événement" :value="$item->evenement" maxlength="180" required/></div>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="award-description-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-align-left" aria-hidden="true"></i></span>
                    <div><h2 id="award-description-title">Présentation de la distinction</h2><p>Le texte qui met en valeur cette reconnaissance.</p></div>
                </header>
                <div class="sgi-content-fields"><x-admin.textarea name="description" label="Description" :value="$item->description" rows="6" required/></div>
            </section>
        </div>
        <aside class="sgi-order-stack" aria-label="Illustration et publication">
            <section class="sgi-order-card" aria-labelledby="award-image-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-image" aria-hidden="true"></i></span>
                    <div><h2 id="award-image-title">Illustration</h2><p>Une image facultative de la récompense ou de l’événement.</p></div>
                </header>
                <div class="sgi-content-fields"><x-admin.upload name="image" label="Image de la récompense" :url="\App\Support\PublicMedia::url($item->image)"/></div>
            </section>
            <section class="sgi-order-card" aria-labelledby="award-publication-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-eye" aria-hidden="true"></i></span>
                    <div><h2 id="award-publication-title">Publication</h2><p>Gérez la visibilité de cette distinction.</p></div>
                </header>
                <div class="sgi-content-fields"><x-admin.switch name="statut" label="Récompense active" description="Affichée sur le site lorsque cette option est activée." :checked="$item->exists ? $item->statut : true"/></div>
            </section>
        </aside>
    </div>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.awards.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@endsection
