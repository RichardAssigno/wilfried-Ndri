@extends('admin.layouts.app')
@section('title','Sections À propos')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Sections À propos <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Les sections sont affichées selon leur ordre.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.about-sections.create') }}" data-admin-modal data-modal-title="Ajouter — Sections À propos" data-modal-size="modal-lg"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter une section</a></div></div>

<x-admin.table id="datatable-about-sections" :order-column="3" order-direction="asc"><thead><tr><th scope="col">N°</th><th scope="col">Section</th><th scope="col">Contenu</th><th scope="col">Ordre</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Section"><div class="logement-crud-identity"><span class="logement-crud-icon"><i class="fas fa-align-left"></i></span><div><strong>{{ $item->titre }}</strong><small>Contenu du site</small></div></div></td>
<td data-label="Contenu" data-search="{{ $item->contenu }}"><p class="sgi-excerpt">{{ Str::limit($item->contenu,120) }}</p></td>
<td data-label="Ordre"><span class="logement-crud-badge">{{ $item->ordre }}</span></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="about-sections" :item="$item" size="modal-lg"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-align-left d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
