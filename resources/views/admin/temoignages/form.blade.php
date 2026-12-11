@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier le témoignage' : 'Nouveau témoignage')
@section('content')
<form data-admin-form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.temoignages.update',$item) : route('admin.temoignages.store') }}" class="sgi-form sgi-testimonial-form" data-modal-title="{{ $item->exists ? 'Modifier le témoignage' : 'Nouveau témoignage' }}" data-modal-description="{{ $item->exists ? $item->nom.' · Avis et publication sur le site' : 'Renseignez l’auteur, son message et les options de publication.' }}" data-modal-icon="fa-comment-dots">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="sgi-order-summary" aria-label="Résumé du témoignage">
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-comment-dots" aria-hidden="true"></i></span>
            <div><small>Témoignage</small><strong>{{ $item->exists ? '#'.$item->id : 'Nouvel avis' }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
            <div><small>{{ $item->exists ? 'Auteur actuel' : 'Auteur' }}</small><strong>{{ $item->exists ? $item->nom : 'À renseigner' }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-eye" aria-hidden="true"></i></span>
            <div><small>{{ $item->exists ? 'Statut actuel' : 'Publication' }}</small>@if($item->exists)<x-admin.badge :status="$item->statut"/>@else<strong>À définir</strong>@endif</div>
        </div>
    </div>
    <div class="sgi-order-layout">
        <div class="sgi-order-stack">
            <section class="sgi-order-card sgi-order-card--client" aria-labelledby="testimonial-author-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-user" aria-hidden="true"></i></span>
                    <div><h2 id="testimonial-author-title">Auteur du témoignage</h2><p>L’identité affichée avec l’avis sur le site.</p></div>
                </header>
                <div class="sgi-testimonial-fields sgi-form-grid sgi-form-grid--two">
                    <x-admin.input name="nom" label="Nom" :value="$item->nom" maxlength="150" required autofocus/>
                    <x-admin.input name="fonction" label="Fonction / qualité" :value="$item->fonction" maxlength="180" placeholder="Ex. Mariée, Abidjan"/>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="testimonial-message-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-quote-left" aria-hidden="true"></i></span>
                    <div><h2 id="testimonial-message-title">Message du client</h2><p>Le retour d’expérience à partager sur la vitrine.</p></div>
                </header>
                <div class="sgi-testimonial-fields">
                    <x-admin.textarea name="message" label="Témoignage" :value="$item->message" rows="6" maxlength="2000" help="Jusqu’à 2 000 caractères." required/>
                </div>
            </section>
        </div>
        <aside class="sgi-order-stack" aria-label="Photo et publication">
            <section class="sgi-order-card" aria-labelledby="testimonial-photo-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-camera" aria-hidden="true"></i></span>
                    <div><h2 id="testimonial-photo-title">Photo de l’auteur</h2><p>Un portrait facultatif pour accompagner son avis.</p></div>
                </header>
                <div class="sgi-testimonial-fields">
                    <x-admin.upload name="photo" label="Portrait" :url="\App\Support\PublicMedia::url($item->photo)"/>
                </div>
            </section>
            <section class="sgi-order-card" aria-labelledby="testimonial-publication-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-eye" aria-hidden="true"></i></span>
                    <div><h2 id="testimonial-publication-title">Publication</h2><p>Gérez la visibilité du témoignage.</p></div>
                </header>
                <div class="sgi-testimonial-fields">
                    <x-admin.switch name="statut" label="Témoignage actif" description="Affiché sur le site lorsque cette option est activée." :checked="$item->exists ? $item->statut : true"/>
                </div>
            </section>
        </aside>
    </div>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.temoignages.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@endsection
