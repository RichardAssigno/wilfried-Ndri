@extends('admin.layouts.app')
@section('title','Messages contact')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
<div class="logement-crud-header"><div><h2>Messages contact <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Consultez et traitez les demandes reçues depuis le site.</p></div><div class="logement-crud-actions"></div></div>

<x-admin.table id="datatable-contacts" :order-column="3" order-direction="desc"><thead><tr><th scope="col">N°</th><th scope="col">Expéditeur</th><th scope="col">Sujet</th><th scope="col">Date</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>@forelse($items as $item)<tr><td data-label="N°">{{ $loop->iteration }}</td>
<td data-label="Expéditeur"><div class="logement-crud-identity"><span class="logement-crud-icon"><i class="fas fa-envelope"></i></span><div><strong>{{ $item->nom }}</strong><small>{{ $item->email }}</small></div></div></td>
<td data-label="Sujet">{{ $item->sujet }}</td>
<td data-label="Date" data-order="{{ $item->created_at->timestamp }}">{{ $item->created_at->format('d/m/Y H:i') }}</td>
<td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
<td data-label="Actions"><div class="sgi-row-actions"><a href="{{ route('admin.contacts.show',$item) }}" data-admin-modal data-modal-title="Messages contact #{{ $item->id }}" data-modal-size="modal-xl" class="btn btn-outline-primary btn-sm" aria-label="Voir les détails" title="Voir les détails"><i class="fas fa-eye" aria-hidden="true"></i></a></div></td></tr>
@empty<tr><td colspan="6"><i class="fas fa-envelope d-block mb-2" aria-hidden="true"></i>Aucun résultat à afficher.</td></tr>@endforelse</tbody></x-admin.table>

</div>
@endsection
