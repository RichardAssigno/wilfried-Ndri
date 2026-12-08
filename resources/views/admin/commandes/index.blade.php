@extends('admin.layouts.app')
@section('title','Commandes')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Commandes <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Suivez les demandes clients et leur état de traitement.</p></div><div class="logement-crud-actions"></div></div>
<form class="sgi-filters" method="GET"><div class="form-group"><label>Statut</label><select name="statut" class="form-control" data-admin-select aria-label="Filtrer par statut"><option value="">Tous statuts</option>@foreach($statuses as $s)<option value="{{ $s }}" @selected(request('statut')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select></div><div class="form-group"><label>Urgence</label><select name="urgence" class="form-control" data-admin-select aria-label="Filtrer par urgence"><option value="">Toutes urgences</option><option value="1" @selected(request('urgence')==='1')>Urgentes</option><option value="0" @selected(request('urgence')==='0')>Non urgentes</option></select></div><div class="form-group"><label>Modèle</label><select name="modele" class="form-control" data-admin-select aria-label="Filtrer par modele"><option value="">Tous modèles</option>@foreach($modeles as $m)<option value="{{ $m->id }}" @selected(request('modele')==$m->id)>{{ $m->nom }}</option>@endforeach</select></div><x-admin.button type="submit">Filtrer</x-admin.button><a href="{{ route('admin.commandes.index') }}" class="btn btn-light" title="Réinitialiser les filtres"><i class="fas fa-undo mr-2" aria-hidden="true"></i>Réinitialiser</a></form>
<x-admin.table id="datatable-commandes" :order-column="3" order-direction="desc"><thead><tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Modèle</th><th scope="col">Date</th><th scope="col">Urgence</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Client"><div class="logement-crud-identity"><span class="logement-crud-icon"><i class="fas fa-user"></i></span><div><strong>{{ $item->prenoms }} {{ $item->nom }}</strong><small>{{ $item->telephone }}</small></div></div></td>
<td data-label="Modèle">{{ $item->modele?->nom ?? 'Sur mesure' }}</td>
<td data-label="Date" data-order="{{ $item->created_at->timestamp }}">{{ $item->created_at->format('d/m/Y H:i') }}</td>
<td data-label="Urgence">@if($item->urgence)<span class="logement-crud-badge sgi-badge-warning">Urgente</span>@else<span class="text-muted">Normale</span>@endif</td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><div class="sgi-row-actions"><a href="{{ route('admin.commandes.show',$item) }}" data-admin-modal data-modal-title="Commandes #{{ $item->id }}" data-modal-size="modal-xl" class="btn btn-outline-primary btn-sm" aria-label="Voir les détails" title="Voir les détails"><i class="fas fa-eye" aria-hidden="true"></i></a></div></td></tr>
@empty<tr><td colspan="7"><i class="fas fa-shopping-bag d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
