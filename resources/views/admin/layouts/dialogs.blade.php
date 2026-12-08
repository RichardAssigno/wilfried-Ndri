<div class="modal fade" id="admin-modal" tabindex="-1" role="dialog" aria-labelledby="admin-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" id="admin-modal-dialog"><div class="modal-content logement-crud-modal" id="admin-modal-panel">
        <div class="modal-header"><div class="logement-crud-modal-title"><span><i class="fas fa-edit" aria-hidden="true"></i></span><div><h5 id="admin-modal-title">Formulaire</h5><small>{{ $siteBrand['name'] }} · Administration</small></div></div><button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button></div>
        <div class="modal-body" id="admin-modal-body" aria-live="polite"></div>
        <div class="modal-footer" id="admin-modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button></div>
    </div></div>
</div>
<div class="modal fade" id="admin-confirm" tabindex="-1" role="alertdialog" aria-labelledby="admin-confirm-title" aria-describedby="admin-confirm-description" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content logement-crud-modal">
        <div class="modal-header"><div class="logement-crud-modal-title"><span><i class="fas fa-exclamation-triangle text-danger" aria-hidden="true"></i></span><div><h5 id="admin-confirm-title">Confirmer la suppression</h5><small>Suppression de l’élément sélectionné</small></div></div><button type="button" class="close" data-dismiss="modal" aria-label="Fermer">&times;</button></div>
        <div class="modal-body"><p id="admin-confirm-description">Voulez-vous vraiment supprimer cet élément ?</p></div>
        <div class="modal-footer"><button id="admin-confirm-cancel" type="button" class="btn btn-light" data-dismiss="modal">Annuler</button><button id="admin-confirm-ok" type="button" class="btn btn-danger"><i class="fas fa-trash-alt mr-2" aria-hidden="true"></i>Supprimer</button></div>
    </div></div>
</div>
<div id="admin-toasts" class="admin-toasts" aria-live="polite" data-success="{{ session('success') }}"></div>
<script src="{{ asset('admin-sgi/jquery/dist/jquery.js') }}"></script>
<script src="{{ asset('admin-sgi/popper.js/dist/umd/popper.js') }}"></script>
<script src="{{ asset('admin-sgi/bootstrap/dist/js/bootstrap.js') }}"></script>
<script src="{{ asset('admin-sgi/select2/dist/js/select2.full.js') }}"></script>
<script src="{{ asset('admin-sgi/admin.js') }}?v={{ filemtime(public_path('admin-sgi/admin.js')) }}"></script>

<script src="{{ asset('admin-sgi/datatables.net/js/jquery.dataTables.js') }}"></script>
<script src="{{ asset('admin-sgi/datatables.net-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('admin-sgi/datatables.js') }}?v={{ filemtime(public_path('admin-sgi/datatables.js')) }}"></script>
