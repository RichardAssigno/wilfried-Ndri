/* Same jQuery DataTables 1.10 / Bootstrap 4 stack as SGI logements. */
jQuery(function ($) {
    function enhance(root = document) {
    $(root).find('table[data-admin-datatable]').each(function () {
        if ($.fn.DataTable.isDataTable(this)) return;
        const table = this;
        // DataTables generates its own empty state; colspan placeholders are not data.
        $(table).find('tbody tr').filter(function () { return $(this).children('td[colspan]').length > 0; }).remove();
        const dt = $(table).DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Toutes']],
            order: [[Number(table.dataset.orderColumn || 1), table.dataset.orderDirection || 'asc']],
            columnDefs: [{ orderable: false, searchable: false, targets: [0, -1] }],
            search: { search: table.dataset.initialSearch || '' },
            autoWidth: false,
            language: {
                search: 'Rechercher :', searchPlaceholder: 'Rechercher dans le tableau…',
                lengthMenu: 'Afficher _MENU_ lignes',
                info: '_START_ à _END_ sur _TOTAL_', infoEmpty: '0 à 0 sur 0',
                infoFiltered: '(filtré sur _MAX_ éléments)',
                emptyTable: 'Aucun élément à afficher.', zeroRecords: 'Aucun résultat trouvé.',
                loadingRecords: 'Chargement…', processing: 'Traitement…',
                paginate: { first: 'Premier', last: 'Dernier', previous: 'Précédent', next: 'Suivant' },
                aria: { sortAscending: ': trier par ordre croissant', sortDescending: ': trier par ordre décroissant' }
            },
            drawCallback: function () {
                this.api().column(0, { search: 'applied', order: 'applied' }).nodes().each((cell, i) => { cell.textContent = i + 1; });
            },
            initComplete: function () {
                // Keep controls fixed while wide tables scroll on phones.
                $(table).wrap('<div class="table-responsive" role="region" aria-label="Tableau — défilement horizontal" tabindex="0"></div>');
            }
        });
        // Do not cache a detached page: row actions are handled by delegated events.
        $(table).on('draw.dt', function () { $(table).find('[data-admin-modal]').attr('data-datatable-action', 'true'); });
    });
    }
    document.addEventListener('admin:page-updated', event => enhance(event.detail.root));
    document.addEventListener('admin:before-page-replace', event => {
        $(event.detail.root).find('table[data-admin-datatable]').each(function () {
            if ($.fn.DataTable.isDataTable(this)) $(this).DataTable().destroy();
        });
    });
    enhance();
});
