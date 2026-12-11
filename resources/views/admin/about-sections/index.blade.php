@extends('admin.layouts.app')
@section('title','Sections À propos')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Sections À propos <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Organisez les textes et les images de la page À propos.</p></div><div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.about-sections.create') }}" data-admin-modal data-modal-title="Nouvelle section" data-modal-size="modal-xl"><i class="fas fa-plus mr-2" aria-hidden="true"></i>Ajouter une section</a></div></div>

<x-admin.table id="datatable-about-sections" :order-column="3" order-direction="asc"><thead><tr><th scope="col">N°</th><th scope="col">Section</th><th scope="col">Contenu</th><th scope="col">Ordre</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Section"><div class="logement-crud-identity">@if($item->image)<img class="sgi-thumb" src="{{ \App\Support\PublicMedia::url($item->image) }}" alt="">@else<span class="logement-crud-icon"><i class="fas fa-align-left" aria-hidden="true"></i></span>@endif<div><strong>{{ $item->titre }}</strong><small>Page À propos</small></div></div></td>
<td data-label="Contenu" data-search="{{ $item->contenu }}"><p class="sgi-excerpt">{{ Str::limit($item->contenu,120) }}</p></td>
<td data-label="Ordre" data-order="{{ $item->ordre }}"><span class="logement-crud-badge">{{ $item->ordre }}</span></td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><x-admin.actions resource="about-sections" :item="$item" size="modal-xl" :confirm-status="true" status-subject="la section"/></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-align-left d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
