@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie')
@section('content')
<form data-admin-form method="POST" action="{{ $item->exists ? route('admin.categories.update',$item) : route('admin.categories.store') }}" class="sgi-form sgi-form--compact" data-modal-title="{{ $item->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}" data-modal-description="Organisez les modèles et collections de votre catalogue." data-modal-icon="fa-tags">
    @csrf @if($item->exists) @method('PUT') @endif
    <x-admin.form-section>
        <div class="sgi-form-note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Renseignez le libellé de la catégorie. Son identifiant est généré automatiquement si vous le laissez vide.</span></div>
        <div class="sgi-form-grid sgi-form-grid--two">
            <x-admin.input name="libelle" label="Libellé" :value="$item->libelle" placeholder="Ex. Cérémonie" required autofocus/>
            <x-admin.input name="slug" label="Identifiant" :value="$item->slug" placeholder="Généré automatiquement"/>
            <div class="sgi-grid-full"><x-admin.switch name="statut" label="Catégorie active" description="Disponible pour les modèles du catalogue." :checked="$item->exists ? $item->statut : true"/></div>
        </div>
    </x-admin.form-section>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.categories.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@endsection