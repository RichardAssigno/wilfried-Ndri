@extends('admin.layouts.app')
@section('title','Catégories')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Catégories <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Classez les modèles et collections du site.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.categories.create') }}" data-admin-modal data-modal-title="Ajouter — Catégories" data-modal-size="modal-md"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter une catégorie</a></div></div>

<x-admin.table id="datatable-categories" :order-column="1" order-direction="asc"><thead><tr><th scope="col">N°</th><th scope="col">Catégorie</th><th scope="col">Slug</th><th scope="col">Modèles</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Catégorie"><div class="logement-crud-identity"><span class="logement-crud-icon"><i class="fas fa-tags"></i></span><div><strong>{{ $item->libelle }}</strong><small>Catégorie du catalogue</small></div></div></td>
<td data-label="Slug"><span class="text-muted">{{ $item->slug }}</span></td>
<td data-label="Modèles" data-order="{{ $item->modeles_count }}"><span class="logement-crud-badge">{{ $item->modeles_count }} modèle(s)</span></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="categories" :item="$item" size="modal-md" :confirm-status="true" status-subject="la catégorie"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-tags d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
