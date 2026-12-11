@props(['resource','item','size'=>'modal-lg','confirmStatus'=>false,'statusSubject'=>'cet élément'])
<div class="sgi-row-actions">
<a href="{{ route('admin.'.$resource.'.edit',$item) }}" class="btn btn-outline-primary btn-sm" data-admin-modal data-modal-title="Modifier — {{ $item->nom ?? $item->libelle ?? $item->titre ?? 'Élément' }}" data-modal-size="{{ $size }}" title="Modifier" aria-label="Modifier"><i class="fas fa-pencil-alt" aria-hidden="true"></i></a>
<form method="POST" action="{{ route('admin.'.$resource.'.toggle',$item) }}"
    @if($confirmStatus)
        data-confirm="{{ $item->statut ? 'Désactiver' : 'Activer' }} {{ $statusSubject }} « {{ $item->nom ?? $item->libelle ?? $item->titre ?? 'Élément' }} » ?"
        data-confirm-title="{{ $item->statut ? 'Désactiver' : 'Activer' }} {{ $statusSubject }}"
        data-confirm-button="{{ $item->statut ? 'Oui, désactiver' : 'Oui, activer' }}"
        data-confirm-color="{{ $item->statut ? '#b7791f' : '#278556' }}"
        data-confirm-icon="question"
    @endif>
    @csrf @method('PATCH')
    <button type="submit" class="btn btn-sm {{ $confirmStatus ? 'sgi-status-action '.($item->statut ? 'sgi-status-action--disable' : 'sgi-status-action--enable') : 'btn-outline-secondary' }}" title="{{ $item->statut?'Désactiver':'Activer' }}" aria-label="{{ $item->statut?'Désactiver':'Activer' }}">
        <i class="fas {{ $confirmStatus ? ($item->statut ? 'fa-pause-circle' : 'fa-check-circle') : ($item->statut ? 'fa-toggle-on' : 'fa-toggle-off') }}" aria-hidden="true"></i>
        @if($confirmStatus)<span>{{ $item->statut ? 'Désactiver' : 'Activer' }}</span>@endif
    </button>
</form>
<form method="POST" action="{{ route('admin.'.$resource.'.destroy',$item) }}" data-confirm>@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" title="Supprimer" aria-label="Supprimer"><i class="fas fa-trash-alt" aria-hidden="true"></i></button></form>
</div>
