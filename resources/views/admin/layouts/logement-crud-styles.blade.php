<style>
    .logement-crud-page .content-wrapper { padding-bottom: 2rem; }
    .logement-crud-page .content-wrapper > .content-heading {
        align-items: center;
        background: #fafbfc;
        border: 0;
        border-bottom: 1px solid #cfdbe2;
        border-radius: 0;
        box-shadow: none;
        color: #929292;
        display: flex;
        margin: -20px -20px 20px;
        overflow: visible;
        padding: 20px;
        position: static;
    }
    .logement-crud-page .content-wrapper > .content-heading::after { display: none; }
    .logement-crud-page .content-wrapper > .content-heading > div { font-size: 1.5rem; font-weight: 400; line-height: 1.1; position: static; }
    .logement-crud-page .content-wrapper > .content-heading small { color: #909fa7; display: block; font-size: 12px; font-weight: 400; margin-top: 0; }
    .logement-crud-page .content-wrapper > .content-heading a { color: #5d9cec; }
    .logement-crud-container { width: 100%; }
    .logement-crud-panel { border-radius: .7rem !important; }
    .logement-crud-header {
        align-items: center;
        background: linear-gradient(135deg, #fff 0%, #f7f9fc 100%);
        border-bottom: 1px solid #e7ecf2;
        display: flex;
        justify-content: space-between;
        padding: 1.35rem 1.55rem;
    }
    .logement-crud-header h2 { color: #293846; font-size: 1.08rem; font-weight: 700; margin: 0 0 .35rem; }
    .logement-crud-header p { color: #6f7d8a; font-size: .88rem; margin: 0; }
    .logement-crud-actions { align-items: center; display: flex; gap: .55rem; }
    .logement-crud-actions .btn { padding: .65rem 1rem; }
    .logement-crud-table-wrap { padding: 1rem 1.35rem 1.3rem; }
    .logement-crud-table-wrap .dataTables_wrapper { min-width: 760px; }
    .logement-crud-identity { align-items: center; display: flex; gap: .7rem; min-width: 220px; }
    .logement-crud-icon {
        align-items: center;
        background: #edf5ff;
        border: 1px solid #d9e9fc;
        border-radius: .6rem;
        color: #4a89dc;
        display: inline-flex;
        flex: 0 0 40px;
        height: 40px;
        justify-content: center;
    }
    .logement-crud-identity strong { color: #334354; display: block; font-size: .86rem; }
    .logement-crud-identity small { color: #909ba6; display: block; font-size: .72rem; margin-top: .12rem; }
    .logement-crud-badge { background: #edf8fc; border-radius: 1rem; color: #1388a8; display: inline-flex; font-size: .75rem; font-weight: 700; padding: .3rem .65rem; }
    .logement-crud-modal { border: 0; border-radius: .8rem; box-shadow: 0 18px 50px rgba(31, 47, 68, .18); overflow: hidden; }
    .logement-crud-modal .modal-header { align-items: center; background: #f8fbff; border-bottom: 1px solid #e4ebf3; padding: 1rem 1.25rem; }
    .logement-crud-modal-title { align-items: center; display: flex; gap: .75rem; }
    .logement-crud-modal-title > span { align-items: center; background: #eaf3ff; border-radius: .65rem; color: #4a89dc; display: inline-flex; flex: 0 0 42px; height: 42px; justify-content: center; }
    .logement-crud-modal-title h5 { color: #293846; font-size: 1rem; font-weight: 700; margin: 0; }
    .logement-crud-modal-title small { color: #7d8a97; display: block; font-size: .76rem; margin-top: .18rem; }
    .logement-crud-modal .modal-body { max-height: calc(100vh - 210px); overflow-y: auto; padding: 1.35rem; }
    .logement-crud-note { align-items: flex-start; background: #edf7ff; border: 1px solid #d8eafb; border-radius: .55rem; color: #42637c; display: flex; font-size: .8rem; gap: .55rem; margin-bottom: 1.1rem; padding: .75rem .85rem; }
    .logement-crud-note i { color: #4a89dc; margin-top: .1rem; }
    .logement-crud-contact { color: #647382; display: grid; font-size: .78rem; gap: .28rem; min-width: 220px; }
    .logement-crud-contact i { color: #8ca5bd; margin-right: .45rem; text-align: center; width: 14px; }
    @media (max-width: 767.98px) {
        .logement-crud-page .content-wrapper > .content-heading { margin: -15px -15px 20px; padding: 15px; }
        .logement-crud-header { align-items: stretch; flex-direction: column; gap: 1rem; }
        .logement-crud-actions { align-items: stretch; flex-direction: column; }
        .logement-crud-actions .btn { width: 100%; }
    }
</style>
