@props(['orderColumn'=>1, 'orderDirection'=>'asc'])
<div class="logement-crud-table-wrap sgi-datatable-wrap">
<table data-admin-datatable data-order-column="{{ $orderColumn }}" data-order-direction="{{ $orderDirection }}" data-initial-search="{{ request('q', '') }}" {{ $attributes->merge(['class'=>'table table-hover w-100 sgi-table']) }}>{{ $slot }}</table>
</div>