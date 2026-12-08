@extends('admin.layouts.app')
@section('title',$item->exists?'Modifier la catégorie':'Nouvelle catégorie')
@section('content')
<form data-admin-form method="POST" action="{{ $item->exists?route('admin.categories.update',$item):route('admin.categories.store') }}" class="mx-auto max-w-3xl">
    @csrf @if($item->exists)@method('PUT')@endif
    <x-admin.card class="space-y-5">
        <div class="sgi-form-heading"><h2 class="text-base font-semibold text-slate-800">Informations de la catégorie</h2><p class="mt-1 text-sm text-slate-400">Organisez les œuvres affichées dans la collection.</p></div>
        <x-admin.input name="libelle" label="Libellé" :value="$item->libelle" required autofocus/>
        <x-admin.input name="slug" label="Slug (généré automatiquement si vide)" :value="$item->slug"/>
        <label class="flex items-center gap-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-600"><input type="checkbox" name="statut" value="1" @checked(old('statut',$item->exists?$item->statut:true)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"> Catégorie active</label>
        <div class="sgi-form-actions"><x-admin.button :href="route('admin.categories.index')" variant="light" data-modal-close>Annuler</x-admin.button><x-admin.button type="submit"><i class="fas fa-save mr-2" aria-hidden="true"></i>Enregistrer</x-admin.button></div>
    </x-admin.card>
</form>
@endsection
