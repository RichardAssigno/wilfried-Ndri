@extends('admin.layouts.app')
@section('title','Témoignages')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Témoignages <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Gérez les avis visibles sur le site.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.temoignages.create') }}" data-admin-modal data-modal-title="Ajouter — Témoignages" data-modal-size="modal-xl"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter un témoignage</a></div></div>

<x-admin.table id="datatable-temoignages" :order-column="1" order-direction="asc"><thead><tr><th scope="col">N°</th><th scope="col">Auteur</th><th scope="col">Témoignage</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Auteur"><div class="logement-crud-identity">@if($item->photo)<img class="sgi-thumb" src="{{ \App\Support\PublicMedia::url($item->photo) }}" alt="">@else<span class="logement-crud-icon"><i class="fas fa-user" aria-hidden="true"></i></span>@endif<div><strong>{{ $item->nom }}</strong><small>{{ $item->fonction ?: 'Avis client' }}</small></div></div></td>
<td data-label="Témoignage" data-search="{{ $item->message }}"><p class="sgi-excerpt">{{ Str::limit($item->message,150) }}</p></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="temoignages" :item="$item" size="modal-xl" :confirm-status="true" status-subject="le témoignage"/></td></tr>
@empty<tr><td colspan="5"><i class="fas fa-comment d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
