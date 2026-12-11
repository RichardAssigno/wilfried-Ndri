@php
    $siteBrand = \App\Support\SiteBrand::current();
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — {{ $siteBrand['name'] }}</title>
    <link rel="icon" href="{{ $siteBrand['favicon'] }}">
    
    <style>
        :root{--adm-indigo:#312e81;--adm-indigo-dark:#1e1b4b;--adm-gold:#c5a46d}
        .admin-shell{font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif}.admin-shell h1,.admin-shell h2,.admin-shell h3,.admin-shell p{margin-top:0}.admin-sidebar,.admin-main,.admin-nav-label,.admin-nav-link{transition:all .2s ease}.admin-nav-link.active{background:rgba(255,255,255,.14);color:#fff;box-shadow:inset 3px 0 0 var(--adm-gold)}.admin-nav-link:hover{background:rgba(255,255,255,.09);color:#fff}.admin-page-enter{animation:pageIn .28s ease both}@keyframes pageIn{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:none}}#admin-progress{opacity:0;transition:opacity .15s ease}#admin-progress.active{opacity:1}#admin-progress-bar{width:0;transition:width .25s ease}.admin-modal-panel{animation:modalIn .2s ease both}@keyframes modalIn{from{opacity:0;transform:translateY(14px) scale(.985)}to{opacity:1;transform:none}}.admin-toast{animation:toastIn .25s ease both}@keyframes toastIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:none}}.admin-toast.out{opacity:0;transform:translateX(20px);transition:.2s}.admin-spinner{width:18px;height:18px;border:2px solid #e0e7ff;border-top-color:#4f46e5;border-radius:999px;animation:spin .7s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}
        @media(min-width:1024px){body.admin-sidebar-collapsed .admin-sidebar{width:5rem}body.admin-sidebar-collapsed .admin-main{margin-left:5rem}body.admin-sidebar-collapsed .admin-collapse-hide,body.admin-sidebar-collapsed #admin-menu-search-wrap,body.admin-sidebar-collapsed .admin-nav-label,body.admin-sidebar-collapsed .admin-logo{display:none}body.admin-sidebar-collapsed #admin-sidebar-head{justify-content:center;padding-left:.75rem;padding-right:.75rem}body.admin-sidebar-collapsed #admin-collapse-toggle{margin-left:0}body.admin-sidebar-collapsed .admin-nav-link{justify-content:center;gap:0;font-size:0;padding-left:.75rem;padding-right:.75rem}body.admin-sidebar-collapsed .admin-nav-link svg{width:1.15rem;height:1.15rem}body.admin-sidebar-collapsed #admin-collapse-icon{transform:rotate(180deg)}}
        @media print{.admin-sidebar,.admin-header,.admin-no-print{display:none!important}.admin-main{margin:0!important}}
    </style>
    @include('admin.layouts.theme')
    @stack('head')
</head>
<body class="admin-shell logement-ui logement-crud-page min-h-screen bg-slate-50 text-slate-800">
@php
$navGroups=[
['Principal',[['admin.dashboard','Tableau de bord','M3 12l2-2 7-7 7 7M5 10v10h4v-6h6v6h4V10'],['admin.guide.index','Guide d’utilisation','M4 4h6a2 2 0 012 2v15a4 4 0 00-4-2H4V4zM20 4h-6a2 2 0 00-2 2v15a4 4 0 014-2h4V4z']]],
['Catalogue',[['admin.categories.index','Catégories','M7 7h.01M7 3h5l9 9-9 9-9-9V7a4 4 0 014-4z'],['admin.modeles.index','Modèles / Œuvres','M4 16l5-5 7 7m-2-4 2-2 5 5M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z']]],
['Activité',[['admin.commandes.index','Commandes','M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-3-2V6a2 2 0 012-2z'],['admin.contacts.index','Messages contact','M3 8l8 5a2 2 0 002 0l8-5M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],['admin.temoignages.index','Témoignages','M8 10h.01M12 10h.01M16 10h.01M21 12c0 4-4 7-9 7a10 10 0 01-4-.9L3 19l1-3a7 7 0 01-1-4c0-4 4-7 9-7s9 3 9 7z']]],
['Contenu du site',[['admin.storefront-header.edit','En-tête de la vitrine','M3 3h18v18H3zM3 8h18M8 8v13'],['admin.header-media.index','Photos et vidéos de l’en-tête','M4 4h16v16H4zM4 15l5-5 4 4 3-3 4 4'],['admin.about-sections.index','À propos','M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],['admin.stylistes.index','Stylistes','M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],['admin.awards.index','Récompenses','M12 3l3 6 6 1-4 5 1 6-6-3-6 3 1-6-4-5 6-1 3-6z'],['admin.settings.edit','Paramètres','M12 15a3 3 0 100-6 3 3 0 000 6zm8-3a8 8 0 01-.2 2l2 1-2 4-2-1a8 8 0 01-3 2l-.5 2h-4l-.5-2a8 8 0 01-3-2l-2 1-2-4 2-1a8 8 0 010-4l-2-1 2-4 2 1a8 8 0 013-2l.5-2h4l.5 2a8 8 0 013 2l2-1 2 4-2 1a8 8 0 01.2 2z']]],
['Compte',[['admin.profile.edit','Mon compte','M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z']]]];
@endphp
<div id="admin-progress" class="fixed inset-x-0 top-0 z-[100] h-[3px] pointer-events-none"><div id="admin-progress-bar" class="h-full bg-gradient-to-r from-indigo-500 via-violet-400 to-amber-300 shadow-[0_0_10px_rgba(99,102,241,.7)]"></div></div>
<aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-gradient-to-b from-indigo-950 via-indigo-900 to-indigo-800 text-white shadow-2xl lg:translate-x-0">
    <div id="admin-sidebar-head" class="flex h-[73px] items-center gap-3 border-b border-white/10 px-5">@if($siteBrand['logo'])<img src="{{ $siteBrand['logo'] }}" alt="{{ $siteBrand['name'] }}" class="admin-logo h-10 w-10 shrink-0 rounded-xl bg-white object-contain p-1 shadow-sm">@else<div class="admin-logo grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-sm font-black tracking-[.16em] text-indigo-950 shadow-sm">SO</div>@endif<div class="admin-collapse-hide min-w-0"><p class="truncate text-sm font-bold tracking-[.18em]">{{ Str::before($siteBrand['name'], ' Officiel') }}</p><p class="text-[10px] uppercase tracking-[.15em] text-indigo-300">Administration</p></div><button id="admin-collapse-toggle" type="button" class="ml-auto hidden h-8 w-8 shrink-0 place-items-center rounded-lg text-indigo-200 hover:bg-white/10 hover:text-white lg:grid" aria-label="Réduire le menu" title="Réduire le menu"><svg id="admin-collapse-icon" class="h-5 w-5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button></div>
    <nav class="flex-1 overflow-y-auto px-3 py-4"><div id="admin-menu-search-wrap" class="mb-3 px-1"><label class="relative block"><svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M21 21l-4-4m1-5.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg><input id="admin-menu-search" type="search" placeholder="Rechercher un menu…" class="w-full rounded-lg border border-indigo-700 bg-indigo-950/40 py-2 pl-9 pr-3 text-xs text-white outline-none placeholder:text-indigo-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/20"></label></div>
    @foreach($navGroups as [$groupLabel,$items])<div class="admin-menu-group"><p class="admin-nav-label px-3 pb-1 pt-4 text-[10px] font-bold uppercase tracking-[.16em] text-indigo-400">{{ $groupLabel }}</p>@foreach($items as [$routeName,$label,$path])@php $prefix=Str::beforeLast($routeName,'.');$active=$routeName==='admin.dashboard'?request()->routeIs('admin.dashboard'):(request()->routeIs($prefix.'.*')||request()->routeIs($routeName)); @endphp<a href="{{ route($routeName) }}" data-menu-label="{{ Str::lower($label) }}" class="admin-nav-link {{ $active?'active':'' }} mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-indigo-100"><svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $path }}"/></svg><span class="admin-collapse-hide">{{ $label }}</span></a>@endforeach</div>@endforeach<p id="admin-menu-empty" class="hidden px-3 py-8 text-center text-xs text-indigo-300">Aucun menu trouvé.</p></nav>
    <div class="admin-collapse-hide border-t border-white/10 px-5 py-4"><a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 text-xs text-indigo-200 hover:text-white"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M14 3h7v7m0-7L10 14M5 5h5M5 5a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5"/></svg>Voir le site public</a></div>
</aside>
<div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>
<div id="admin-main" class="admin-main flex min-h-screen flex-col lg:ml-64">
    @include('admin.layouts.topbar')
    <main id="admin-page-content" class="content-wrapper admin-page-enter flex-1 p-4 sm:p-6"><div class="content-heading"><div>@yield('title','Tableau de bord')<small>Administration / {{ $siteBrand['name'] }}</small></div></div><x-admin.alert/>@yield('content')</main>
</div>
@include('admin.layouts.dialogs')
@stack('scripts')
</body>
</html>
