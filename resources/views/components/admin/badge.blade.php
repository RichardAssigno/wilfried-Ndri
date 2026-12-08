@props(['status'])
@php
$positive=in_array((string)$status,['1','active','lu','confirmee','terminee']);
$warning=in_array((string)$status,['nouvelle','en_traitement','non_lu']);
$label=is_bool($status)?($status?'Actif':'Inactif'):str_replace('_',' ',(string)$status);
@endphp
<span class="logement-crud-badge sgi-badge {{ $positive?'sgi-badge-success':($warning?'sgi-badge-warning':'sgi-badge-muted') }}"><span aria-hidden="true">●</span> {{ $label }}</span>