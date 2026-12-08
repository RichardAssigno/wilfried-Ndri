@extends('admin.layouts.app')
@section('title','Récompenses')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Récompenses <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Valorisez les distinctions et temps forts de la maison.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.awards.create') }}" data-admin-modal data-modal-title="Ajouter — Récompenses" data-modal-size="modal-lg"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter une récompense</a></div></div>

<x-admin.table id="datatable-awards" :order-column="3" order-direction="desc"><thead><tr><th scope="col">N°</th><th scope="col">Récompense</th><th scope="col">Événement</th><th scope="col">Année</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Récompense"><div class="logement-crud-identity"><span class="logement-crud-icon"><i class="fas fa-award"></i></span><div><strong>{{ $item->titre }}</strong><small>{{ Str::limit($item->description,75) }}</small></div></div></td>
<td data-label="Événement">{{ $item->evenement }}</td>
<td data-label="Année"><span class="logement-crud-badge">{{ $item->annee }}</span></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="awards" :item="$item" size="modal-lg"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-award d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
