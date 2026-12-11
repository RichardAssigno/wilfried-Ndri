@extends('admin.layouts.app')
@section('title','Modèles / Œuvres')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Modèles / Œuvres <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Gérez le catalogue, les images et la disponibilité.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.modeles.create') }}" data-admin-modal data-modal-title="Ajouter — Modèles / Œuvres" data-modal-size="modal-xl"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter un modèle</a></div></div>
<x-admin.table id="datatable-modeles" :order-column="1" order-direction="asc"><thead><tr><th scope="col">N°</th><th scope="col">Modèle</th><th scope="col">Catégorie</th><th scope="col">Prix indicatif</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Modèle"><div class="logement-crud-identity">@if($item->image_principale)<img class="sgi-thumb" src="{{ \App\Support\PublicMedia::url($item->image_principale) }}" alt="">@else<span class="logement-crud-icon"><i class="fas fa-image"></i></span>@endif<div><strong>{{ $item->nom }}</strong><small>{{ $item->slug }}</small></div></div></td>
<td data-label="Catégorie"><span class="logement-crud-badge">{{ $item->category?->libelle ?? '—' }}</span></td>
<td data-label="Prix indicatif" data-order="{{ $item->prix ?? 0 }}">{{ $item->prix ? number_format($item->prix,0,',',' ').' FCFA' : 'Prix sur demande' }}</td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="modeles" :item="$item" size="modal-xl" :confirm-status="true" status-subject="le modèle"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-images d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
