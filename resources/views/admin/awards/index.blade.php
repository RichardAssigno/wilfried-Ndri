@extends('admin.layouts.app')
@section('title','Récompenses')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Récompenses <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Gérez les distinctions et les événements présentés sur le site.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.awards.create') }}" data-admin-modal data-modal-title="Nouvelle récompense" data-modal-size="modal-xl"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter une récompense</a></div></div>

<x-admin.table id="datatable-awards" :order-column="3" order-direction="desc"><thead><tr><th scope="col">N°</th><th scope="col">Récompense</th><th scope="col">Événement</th><th scope="col">Année</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Récompense"><div class="logement-crud-identity">@if($item->image)<img class="sgi-thumb" src="{{ \App\Support\PublicMedia::url($item->image) }}" alt="">@else<span class="logement-crud-icon"><i class="fas fa-trophy" aria-hidden="true"></i></span>@endif<div><strong>{{ $item->titre }}</strong><small class="sgi-content-excerpt">{{ Str::limit($item->description,120) }}</small></div></div></td>
<td data-label="Événement">{{ $item->evenement }}</td>
<td data-label="Année" data-order="{{ $item->annee }}"><span class="logement-crud-badge">{{ $item->annee }}</span></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="awards" :item="$item" size="modal-xl" :confirm-status="true" status-subject="la récompense"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-award d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
