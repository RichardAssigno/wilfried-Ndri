/* global jQuery */
jQuery(($) => {
    $('#sd-dashboard-recentes').DataTable({
        autoWidth: false,
        pageLength: 5,
        lengthMenu: [5, 10],
        order: [[0, 'desc']],
        columnDefs: [{ targets: 4, orderable: false, searchable: false }],
        dom: '<"sd-table-toolbar"lf><"sd-table-scroll"t><"sd-table-footer"ip>',
        language: {
            thousands: ' ', search: 'Rechercher :', searchPlaceholder: 'Dans les dernières commandes…',
            lengthMenu: 'Afficher _MENU_ lignes', info: '_START_ à _END_ sur _TOTAL_ résultats',
            infoEmpty: 'Aucune commande', infoFiltered: '(sur _MAX_ au total)',
            zeroRecords: 'Aucune commande correspondante.', emptyTable: 'Aucune commande pour le moment.',
            paginate: { first: 'Premier', last: 'Dernier', next: 'Suivant', previous: 'Précédent' },
            aria: { sortAscending: ': trier par ordre croissant', sortDescending: ': trier par ordre décroissant' },
        },
        initComplete() {
            $(this).closest('.sd-table-scroll').attr({ role: 'region', 'aria-label': 'Dernières commandes — défilement horizontal', tabindex: 0 });
        },
    });
});
