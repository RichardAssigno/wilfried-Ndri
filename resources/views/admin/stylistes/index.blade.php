@extends('admin.layouts.app')
@section('title', 'Stylistes')
@section('content')
<div class="card logement-crud-panel sgi-list-panel">
    <div class="logement-crud-header">
        <div><h2>Stylistes <span class="logement-crud-badge">{{ $items->count() }}</span></h2><p>Présentez les créateurs de la maison sur la page À propos.</p></div>
        <div class="logement-crud-actions"><a class="btn btn-primary" href="{{ route('admin.stylistes.create') }}" data-admin-modal data-modal-title="Ajouter un styliste" data-modal-size="modal-xl"><i class="fas fa-plus" aria-hidden="true"></i>Ajouter un styliste</a></div>
    </div>
    <x-admin.table id="datatable-stylistes" :order-column="3" order-direction="asc">
        <thead><tr><th scope="col">N°</th><th scope="col">Styliste</th><th scope="col">Présentation</th><th scope="col">Ordre</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td data-label="N°">{{ $loop->iteration }}</td>
                    <td data-label="Styliste"><div class="logement-crud-identity">@if($item->photo)<img class="sgi-thumb" src="{{ \App\Support\PublicMedia::url($item->photo) }}" alt="">@else<span class="logement-crud-icon"><i class="fas fa-user" aria-hidden="true"></i></span>@endif<div><strong>{{ $item->nom }}</strong><small>{{ $item->fonction ?: 'Styliste-modéliste' }}</small></div></div></td>
                    <td data-label="Présentation" data-search="{{ $item->presentation.' '.$item->histoire.' '.$item->specialites }}"><p class="sgi-excerpt">{{ Str::limit($item->presentation ?: $item->histoire, 150) }}</p></td>
                    <td data-label="Ordre" data-order="{{ $item->ordre }}"><span class="logement-crud-badge">{{ $item->ordre }}</span></td>
                    <td data-label="Statut"><x-admin.badge :status="$item->statut"/></td>
                    <td data-label="Actions"><x-admin.actions resource="stylistes" :item="$item" size="modal-xl" :confirm-status="true" status-subject="le styliste"/></td>
                </tr>
            @empty
                <tr><td colspan="6"><i class="fas fa-user d-block mb-2" aria-hidden="true"></i>Aucun styliste pour le moment. Ajoutez un premier profil.</td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
</div>
@endsection
