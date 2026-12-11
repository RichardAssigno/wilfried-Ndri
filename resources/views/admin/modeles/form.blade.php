@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', $item->exists ? 'Modifier le modèle' : 'Nouveau modèle')
@section('content')
<form data-admin-form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.modeles.update',$item) : route('admin.modeles.store') }}" class="sgi-form" data-modal-title="{{ $item->exists ? 'Modifier le modèle' : 'Nouveau modèle' }}" data-modal-description="Présentez votre création et ses informations de confection." data-modal-icon="fa-tshirt">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="sgi-form-layout">
        <div class="sgi-form-stack">
            <x-admin.form-section title="Informations du modèle" description="Les informations affichées dans le catalogue." icon="fa-pen">
                <div class="sgi-form-grid sgi-form-grid--two">
                    <x-admin.input name="nom" label="Nom du modèle" :value="$item->nom" placeholder="Ex. Collection Vitraux" required autofocus/>
                    <x-admin.select name="categories_id" label="Catégorie" required><option value="">Sélectionner une catégorie</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('categories_id',$item->categories_id)==$c->id)>{{ $c->libelle }}</option>@endforeach</x-admin.select>
                    <x-admin.input name="prix" label="Prix indicatif (FCFA)" type="number" :value="$item->prix" min="0" step="0.01" placeholder="Prix sur demande si vide"/>
                    <x-admin.input name="delai_confection" label="Délai de confection" :value="$item->delai_confection" placeholder="Ex. 3 à 4 semaines"/>
                    <x-admin.input name="matieres" label="Matières" :value="$item->matieres" placeholder="Ex. Bazin, soie, broderies"/>
                    <div class="sgi-grid-full"><x-admin.textarea name="description" label="Description" :value="$item->description" rows="5" placeholder="Présentez la coupe, les matières et les détails de la création." required/></div>
                </div>
            </x-admin.form-section>
            <x-admin.form-section title="Publication" icon="fa-eye"><x-admin.switch name="statut" label="Modèle actif" description="Visible dans le catalogue public." :checked="$item->exists ? $item->statut : true"/></x-admin.form-section>
        </div>
        <x-admin.form-section title="Image principale" description="Le visuel de présentation du modèle." icon="fa-image">
            <x-admin.upload name="image_principale" label="Choisir une image" :url="\App\Support\PublicMedia::url($item->image_principale)" preview-id="main-preview" :required="!$item->exists"/>
        </x-admin.form-section>
    </div>
    <div class="sgi-form-actions"><x-admin.button :href="route('admin.modeles.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit" icon="fa-save">Enregistrer</x-admin.button></div>
</form>
@if($item->exists)
<div class="sgi-form-gallery">
    <x-admin.form-section title="Galerie secondaire" description="Ajoutez jusqu’à 10 images pour présenter les détails du modèle." icon="fa-images">
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.modeles.images.store',$item) }}" class="sgi-gallery-upload">
            @csrf
            <div class="sgi-field"><label for="gallery-images">Images supplémentaires</label><input id="gallery-images" class="sgi-file-input" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required></div>
            <x-admin.button type="submit" icon="fa-plus">Ajouter</x-admin.button>
        </form>
        <div class="sgi-gallery">
            @forelse($item->images as $image)
                <article class="sgi-gallery-item"><img src="{{ \App\Support\PublicMedia::url($image->image) }}" alt="Image du modèle {{ $item->nom }}">
                    <div class="sgi-gallery-actions"><x-admin.badge :status="$image->statut"/><div class="sgi-row-actions">
                        <form method="POST" action="{{ route('admin.modeles.images.toggle',[$item,$image]) }}">@csrf @method('PATCH')<button type="submit" class="btn btn-outline-primary" title="Changer le statut de l’image" aria-label="Changer le statut de l’image"><i class="fas fa-exchange-alt" aria-hidden="true"></i></button></form>
                        <form method="POST" action="{{ route('admin.modeles.images.destroy',[$item,$image]) }}" data-confirm>@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger" title="Supprimer l’image" aria-label="Supprimer l’image"><i class="fas fa-trash-alt" aria-hidden="true"></i></button></form>
                    </div></div>
                </article>
            @empty
                <p class="sgi-field-help">Aucune image secondaire pour le moment.</p>
            @endforelse
        </div>
    </x-admin.form-section>
</div>
@endif
@endsection
