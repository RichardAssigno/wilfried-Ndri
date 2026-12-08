<style>
    body.logement-ui {
        --logement-primary: #4a89dc;
        --logement-primary-dark: #2f73ca;
        --logement-primary-soft: #edf5ff;
        --logement-heading: #293846;
        --logement-text: #425466;
        --logement-muted: #7b8794;
        --logement-border: #e4e9ef;
        --logement-surface-soft: #f7f9fb;
        --logement-shadow: 0 3px 16px rgba(30, 45, 65, .09);
        --logement-radius: .75rem;
        background: #f5f7fa;
        color: var(--logement-text);
    }

    .logement-ui .content-wrapper {
        padding-bottom: 2rem;
    }

    .logement-ui .content-wrapper > .content-heading {
        background: linear-gradient(135deg, #eef5ff 0%, #f8fbff 55%, #fff 100%);
        border: 1px solid #dce8f7;
        border-radius: .8rem;
        box-shadow: 0 3px 12px rgba(39, 75, 119, .05);
        color: var(--logement-heading);
        margin-bottom: 1.5rem;
        overflow: hidden;
        padding: 1.25rem 1.5rem;
        position: relative;
    }

    .logement-ui .content-wrapper > .content-heading::after {
        background: rgba(74, 137, 220, .08);
        border-radius: 50%;
        content: '';
        height: 145px;
        pointer-events: none;
        position: absolute;
        right: -45px;
        top: -75px;
        width: 145px;
    }

    .logement-ui .content-wrapper > .content-heading > div {
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.35;
        position: relative;
        z-index: 1;
    }

    .logement-ui .content-wrapper > .content-heading small,
    .logement-ui .content-wrapper > .content-heading a {
        color: #66788a;
    }

    .logement-ui .content-wrapper > .content-heading small {
        display: block;
        font-size: .85rem;
        font-weight: 400;
        margin-top: .3rem;
    }

    .logement-ui .card {
        border: 0;
        border-radius: var(--logement-radius);
        box-shadow: var(--logement-shadow);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .logement-ui .card .card {
        border: 1px solid #e8edf3;
        box-shadow: none;
    }

    .logement-ui .card-header {
        align-items: center;
        background: linear-gradient(135deg, #fff 0%, #f6f9fc 100%);
        border-bottom: 1px solid #e8edf3;
        color: var(--logement-heading);
        font-size: 1rem;
        font-weight: 700;
        min-height: 58px;
        padding: 1rem 1.25rem;
    }

    .logement-ui .card-header:empty {
        display: none;
    }

    .logement-ui .card-header .card-title,
    .logement-ui .card-title {
        color: var(--logement-heading);
        font-size: 1.05rem;
        font-weight: 700;
    }

    .logement-ui .card-header .card-icon {
        align-items: center;
        background: var(--logement-primary-soft);
        border-radius: .6rem;
        color: var(--logement-primary) !important;
        display: inline-flex;
        flex: 0 0 42px;
        height: 42px;
        justify-content: center;
        width: 42px;
    }

    .logement-ui .card-body {
        overflow-x: auto;
        padding: 1.25rem;
    }

    .logement-ui .card-footer {
        background: #fafbfd;
        border-top: 1px solid #edf0f4;
        padding: .9rem 1.25rem;
    }

    .logement-ui .table-responsive,
    .logement-ui .dataTables_wrapper {
        border-radius: .55rem;
    }

    .logement-ui table.table {
        color: var(--logement-text);
        margin-bottom: 0 !important;
    }

    .logement-ui table.table thead th {
        background: var(--logement-surface-soft);
        border-bottom: 1px solid var(--logement-border) !important;
        border-left: 0;
        border-right: 0;
        border-top: 0;
        color: #687787;
        font-size: .73rem;
        font-weight: 700;
        letter-spacing: .035em;
        padding: .8rem .75rem;
        text-transform: uppercase;
        vertical-align: middle;
        white-space: nowrap;
    }

    .logement-ui table.table tbody td {
        border-color: #edf0f4;
        border-left: 0;
        border-right: 0;
        padding: .8rem .75rem;
        vertical-align: middle;
    }

    .logement-ui table.table-striped tbody tr:nth-of-type(odd) {
        background: #fbfcfe;
    }

    .logement-ui table.table tbody tr {
        transition: background-color .18s ease, transform .18s ease;
    }

    .logement-ui table.table tbody tr:hover {
        background: #f4f8fd;
    }

    .logement-ui .dataTables_wrapper .dt-buttons,
    .logement-ui .dataTables_wrapper .dataTables_length,
    .logement-ui .dataTables_wrapper .dataTables_filter {
        margin-bottom: .85rem;
    }

    .logement-ui .dataTables_wrapper .dt-buttons .btn {
        background: #f3f6f9;
        border: 1px solid #dfe5eb !important;
        box-shadow: none;
        color: #536575;
        font-size: .76rem;
        margin-right: .3rem;
        padding: .42rem .65rem;
    }

    .logement-ui .dataTables_wrapper .dataTables_filter input,
    .logement-ui .dataTables_wrapper .dataTables_length select {
        background: #fff;
        border: 1px solid #d9e1e8;
        border-radius: .45rem;
        min-height: 36px;
        padding: .35rem .6rem;
    }

    .logement-ui .dataTables_wrapper .dataTables_info,
    .logement-ui .dataTables_wrapper .dataTables_paginate {
        color: var(--logement-muted);
        font-size: .82rem;
        padding-top: 1rem;
    }

    .logement-ui .dataTables_wrapper .page-item .page-link,
    .logement-ui .pagination .page-link {
        border-color: #dfe5eb;
        color: #536575;
    }

    .logement-ui .dataTables_wrapper .page-item.active .page-link,
    .logement-ui .pagination .page-item.active .page-link {
        background: var(--logement-primary);
        border-color: var(--logement-primary);
        color: #fff;
    }

    .logement-ui label,
    .logement-ui .col-form-label {
        color: #3f4d5a;
        font-size: .86rem;
        font-weight: 600;
        margin-bottom: .4rem;
    }

    .logement-ui .form-group {
        margin-bottom: 1.05rem;
    }

    .logement-ui .form-control,
    .logement-ui .custom-select {
        background-color: #fff;
        border-color: #d9e1e8;
        border-radius: .45rem;
        color: var(--logement-text);
        min-height: 42px;
    }

    .logement-ui textarea.form-control {
        min-height: 100px;
    }

    .logement-ui .form-control:focus,
    .logement-ui .custom-select:focus {
        border-color: #78a7e5;
        box-shadow: 0 0 0 .15rem rgba(74, 137, 220, .13);
    }

    .logement-ui .select2-container {
        width: 100% !important;
    }

    .logement-ui .select2-container .select2-selection {
        border-color: #d9e1e8;
        border-radius: .45rem;
        min-height: 42px;
    }

    .logement-ui .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px;
        padding-left: .75rem;
    }

    .logement-ui .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .logement-ui .select2-container--default.select2-container--focus .select2-selection,
    .logement-ui .select2-container--default.select2-container--open .select2-selection {
        border-color: #78a7e5;
        box-shadow: 0 0 0 .15rem rgba(74, 137, 220, .13);
    }

    .logement-ui .btn {
        border-radius: .45rem;
        font-weight: 600;
        transition: box-shadow .18s ease, transform .18s ease, background-color .18s ease;
    }

    .logement-ui .btn:hover {
        transform: translateY(-1px);
    }

    .logement-ui .btn-primary {
        background: var(--logement-primary);
        border-color: var(--logement-primary);
        box-shadow: 0 4px 10px rgba(74, 137, 220, .2);
    }

    .logement-ui .btn-primary:hover,
    .logement-ui .btn-primary:focus {
        background: var(--logement-primary-dark);
        border-color: var(--logement-primary-dark);
    }

    .logement-ui .btn-outline-primary {
        border-color: #c8d9ee;
        color: var(--logement-primary);
    }

    .logement-ui .btn-outline-primary:hover {
        background: var(--logement-primary-soft);
        border-color: #aac8eb;
        color: var(--logement-primary-dark);
    }

    .logement-ui .btn-danger,
    .logement-ui .btn-outline-danger:hover {
        box-shadow: 0 4px 10px rgba(239, 83, 80, .15);
    }

    .logement-ui .badge,
    .logement-ui .label {
        border-radius: 1rem;
        font-size: .75rem;
        font-weight: 700;
        padding: .35rem .6rem;
    }

    .logement-ui .nav-tabs {
        border-bottom: 1px solid var(--logement-border);
        gap: .25rem;
    }

    .logement-ui .nav-tabs .nav-link {
        border: 0;
        border-bottom: 2px solid transparent;
        color: #657383;
        font-weight: 600;
        padding: .75rem 1rem;
    }

    .logement-ui .nav-tabs .nav-link.active,
    .logement-ui .nav-tabs .nav-item.show .nav-link {
        background: transparent;
        border-bottom-color: var(--logement-primary);
        color: var(--logement-primary-dark);
    }

    .logement-ui .alert {
        border: 0;
        border-left: 4px solid currentColor;
        border-radius: .6rem;
        box-shadow: 0 2px 10px rgba(30, 45, 65, .06);
    }

    .logement-ui .modal-content {
        border: 0;
        border-radius: var(--logement-radius);
        box-shadow: 0 12px 36px rgba(30, 45, 65, .18);
        overflow: hidden;
    }

    .logement-ui .modal-header {
        background: linear-gradient(135deg, #fff 0%, #f5f8fb 100%);
        border-bottom: 1px solid #e8edf3;
        padding: 1rem 1.2rem;
    }

    .logement-ui .modal-title {
        color: var(--logement-heading);
        font-size: 1rem;
        font-weight: 700;
    }

    .logement-ui .modal-body {
        padding: 1.2rem;
    }

    .logement-ui .modal-footer {
        background: #fafbfd;
        border-top: 1px solid #edf0f4;
        padding: .85rem 1.2rem;
    }

    .logement-ui .dropdown-menu {
        border: 1px solid #e4e9ef;
        border-radius: .55rem;
        box-shadow: 0 8px 24px rgba(30, 45, 65, .14);
        overflow: hidden;
    }

    .logement-ui .dropdown-item {
        color: #536575;
        padding: .55rem .85rem;
    }

    .logement-ui .dropdown-item:hover {
        background: var(--logement-primary-soft);
        color: var(--logement-primary-dark);
    }

    .logement-ui .card-clickable,
    .logement-ui .card-survoler {
        transition: box-shadow .2s ease, transform .2s ease;
    }

    .logement-ui .card-clickable:hover,
    .logement-ui .card-survoler:hover {
        box-shadow: 0 8px 24px rgba(30, 45, 65, .14) !important;
        transform: translateY(-2px);
    }

    @media (max-width: 767.98px) {
        .logement-ui .content-wrapper > .content-heading {
            padding: 1rem;
        }

        .logement-ui .card-header,
        .logement-ui .card-body,
        .logement-ui .card-footer {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .logement-ui .card-header.d-flex {
            align-items: flex-start !important;
            gap: .75rem;
        }

        .logement-ui table.table {
            min-width: 720px;
        }

        .logement-ui .dataTables_wrapper {
            overflow-x: auto;
        }
    }
</style>
