@props(['paginator'])
<div class="sgi-table-footer">
<p>Affichage de {{ $paginator->firstItem() ?? 0 }} à {{ $paginator->lastItem() ?? 0 }} sur {{ $paginator->total() }} élément(s)</p>
@if($paginator->hasPages())<nav aria-label="Pagination"><ul class="pagination pagination-sm mb-0">
@if($paginator->onFirstPage())<li class="page-item disabled"><span class="page-link" aria-disabled="true">Précédent</span></li>@else<li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Précédent</a></li>@endif
@foreach($paginator->getUrlRange(max(1,$paginator->currentPage()-2),min($paginator->lastPage(),$paginator->currentPage()+2)) as $page=>$url)
<li class="page-item {{ $page===$paginator->currentPage()?'active':'' }}">@if($page===$paginator->currentPage())<span class="page-link" aria-current="page">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}">{{ $page }}</a>@endif</li>
@endforeach
@if($paginator->hasMorePages())<li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant</a></li>@else<li class="page-item disabled"><span class="page-link" aria-disabled="true">Suivant</span></li>@endif
</ul></nav>@endif
</div>