<div class="modal fade" id="admin-modal" tabindex="-1" role="dialog" aria-labelledby="admin-modal-title" aria-describedby="admin-modal-description" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" id="admin-modal-dialog"><div class="modal-content logement-crud-modal sgi-dialog" id="admin-modal-panel">
        <div class="modal-header"><div class="sgi-dialog-heading"><span class="sgi-dialog-icon"><i id="admin-modal-icon" class="fas fa-pen" aria-hidden="true"></i></span><div><h5 id="admin-modal-title">Formulaire</h5><small id="admin-modal-description">{{ $siteBrand['name'] }} · Administration</small></div></div><button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button></div>
        <div class="modal-body" id="admin-modal-body" aria-live="polite"></div>
        <div class="modal-footer" id="admin-modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button></div>
    </div></div>
</div>
<script src="{{ asset('admin-sgi/jquery/dist/jquery.js') }}"></script>
<script src="{{ asset('admin-sgi/popper.js/dist/umd/popper.js') }}"></script>
<script src="{{ asset('admin-sgi/bootstrap/dist/js/bootstrap.js') }}"></script>
<script src="{{ asset('admin-sgi/select2/dist/js/select2.full.js') }}"></script>
@include('admin.layouts.feedback-scripts')
<script src="{{ asset('admin-sgi/modal-requests.js') }}?v={{ filemtime(public_path('admin-sgi/modal-requests.js')) }}"></script>
<script src="{{ asset('admin-sgi/admin.js') }}?v={{ filemtime(public_path('admin-sgi/admin.js')) }}"></script>
<script src="{{ asset('admin-sgi/topbar.js') }}?v={{ filemtime(public_path('admin-sgi/topbar.js')) }}"></script>
<script src="{{ asset('admin-sgi/storefront-header.js') }}?v={{ filemtime(public_path('admin-sgi/storefront-header.js')) }}"></script>

<script src="{{ asset('admin-sgi/datatables.net/js/jquery.dataTables.js') }}"></script>
<script src="{{ asset('admin-sgi/datatables.net-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('admin-sgi/datatables.js') }}?v={{ filemtime(public_path('admin-sgi/datatables.js')) }}"></script>
