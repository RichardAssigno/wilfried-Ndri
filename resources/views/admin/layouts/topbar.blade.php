@php $notifications = \App\Support\AdminTopbar::notifications(); @endphp
<header class="admin-header stb-header" aria-label="Barre d’outils de l’administration">
    <a class="stb-brand" href="{{ route('admin.dashboard') }}" aria-label="{{ $siteBrand['name'] }} — Tableau de bord">
        @if($siteBrand['logo'])<img class="stb-brand-image" src="{{ $siteBrand['logo'] }}" alt="{{ $siteBrand['name'] }}">@else<span class="stb-brand-monogram">{{ mb_strtoupper(mb_substr($siteBrand['name'], 0, 2)) }}</span>@endif
    </a>
    <div class="stb-toolbar">
        <div class="stb-left">
            <button id="admin-sidebar-toggle" class="stb-icon" type="button" data-local-control aria-label="Réduire le menu" aria-controls="admin-sidebar" aria-expanded="true" title="Réduire le menu"><i class="fas fa-bars" aria-hidden="true"></i></button>
            <a href="{{ route('admin.profile.edit') }}" class="stb-icon stb-account-shortcut" title="Mon compte" aria-label="Mon compte"><i class="fas fa-user" aria-hidden="true"></i></a>
        </div>
        <button class="stb-search-pill" type="button" data-topbar-search data-local-control aria-haspopup="dialog" title="Rechercher une rubrique (Ctrl + K)"><i class="fas fa-search" aria-hidden="true"></i><span>Rechercher une rubrique…</span><kbd>Ctrl K</kbd></button>
        <div class="stb-right">
            <div id="admin-header-spinner" class="stb-progress" role="status" aria-label="Traitement en cours"><span class="admin-spinner"></span></div>
            <button class="stb-icon stb-fullscreen" type="button" data-topbar-fullscreen data-local-control aria-label="Passer en plein écran" title="Plein écran" aria-pressed="false"><i class="fas fa-expand" aria-hidden="true"></i></button>
            <div class="stb-dropdown">
                <button class="stb-icon stb-bell" type="button" data-topbar-toggle="topbar-notifications" data-local-control aria-label="Notifications : {{ $notifications['count'] }} en attente" aria-controls="topbar-notifications" aria-expanded="false" title="Notifications"><i class="fas fa-bell" aria-hidden="true"></i><span class="stb-badge" data-topbar-count @if(!$notifications['count']) hidden @endif>{{ $notifications['count'] > 99 ? '99+' : $notifications['count'] }}</span></button>
                <section id="topbar-notifications" class="stb-popover stb-notifications" data-topbar-panel data-refresh-url="{{ route('admin.topbar') }}" aria-labelledby="topbar-notifications-title" hidden>@include('admin.layouts.topbar-notifications')</section>
            </div>
            <a class="stb-icon stb-guide-shortcut" href="{{ route('admin.guide.index') }}" title="Guide d’utilisation" aria-label="Guide d’utilisation"><i class="fas fa-question-circle" aria-hidden="true"></i></a>
            <div class="stb-dropdown stb-role-wrap">
                <button class="stb-role" type="button" data-topbar-toggle="topbar-role" data-local-control aria-controls="topbar-role" aria-expanded="false"><i class="fas fa-user-tag" aria-hidden="true"></i><span><small>Rôle actif</small><strong>Administrateur</strong></span><i class="fas fa-chevron-down stb-role-arrow" aria-hidden="true"></i></button>
                <section id="topbar-role" class="stb-popover" data-topbar-panel aria-label="Rôle actif" hidden><header class="stb-panel-heading"><div><strong>Mon rôle</strong><small>Vos accès dans cette application</small></div></header><div class="stb-role-description"><span class="stb-menu-icon"><i class="fas fa-user-shield" aria-hidden="true"></i></span><div><strong>Administrateur</strong><p>Gestion du catalogue, de la vitrine et des demandes clients.</p></div><i class="fas fa-check" aria-hidden="true"></i></div></section>
            </div>
            <button class="stb-icon stb-settings-toggle" type="button" data-topbar-drawer data-local-control aria-label="Ouvrir les accès rapides" title="Paramètres et accès rapides" aria-haspopup="dialog"><i class="fas fa-cog" aria-hidden="true"></i></button>
            <div class="stb-dropdown">
                <button id="admin-user-toggle" class="stb-avatar-button" type="button" data-topbar-toggle="admin-user-menu" data-local-control aria-label="Compte de {{ auth()->user()->name }}" aria-controls="admin-user-menu" aria-expanded="false" title="{{ auth()->user()->name }}"><span class="stb-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></button>
                <section id="admin-user-menu" class="stb-popover stb-profile" data-topbar-panel aria-label="Mon compte" hidden>
                    <header class="stb-profile-heading"><span class="stb-avatar stb-avatar-large">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small><span class="stb-role-chip">Administrateur</span></div></header>
                    <a class="stb-menu-link" href="{{ route('admin.profile.edit') }}"><span class="stb-menu-icon"><i class="fas fa-user" aria-hidden="true"></i></span><span><strong>Mon compte</strong><small>Nom, e-mail et mot de passe</small></span><i class="fas fa-chevron-right stb-link-arrow" aria-hidden="true"></i></a>
                    <a class="stb-menu-link" href="{{ route('admin.guide.index') }}"><span class="stb-menu-icon"><i class="fas fa-question-circle" aria-hidden="true"></i></span><span><strong>Guide d’utilisation</strong><small>Un accompagnement pas à pas</small></span><i class="fas fa-chevron-right stb-link-arrow" aria-hidden="true"></i></a>
                    <a class="stb-menu-link" href="{{ url('/') }}" target="_blank" rel="noopener"><span class="stb-menu-icon"><i class="fas fa-external-link-alt" aria-hidden="true"></i></span><span><strong>Voir la vitrine</strong><small>Ouvrir le site public</small></span></a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="stb-logout">@csrf<button type="submit" class="stb-menu-link"><span class="stb-menu-icon"><i class="fas fa-sign-out-alt" aria-hidden="true"></i></span><span><strong>Se déconnecter</strong><small>Fermer ma session</small></span></button></form>
                </section>
            </div>
        </div>
        <h1 class="stb-page-title">@yield('title', 'Administration')</h1>
    </div>
</header>
<dialog class="stb-search-dialog" id="topbar-search-dialog" aria-labelledby="topbar-search-title">
    <header><div><small>Navigation rapide</small><h2 id="topbar-search-title">Où souhaitez-vous aller ?</h2></div><button type="button" class="stb-icon" data-close-topbar-dialog data-local-control aria-label="Fermer la recherche"><i class="fas fa-times" aria-hidden="true"></i></button></header>
    <label class="stb-search-input"><i class="fas fa-search" aria-hidden="true"></i><input type="search" placeholder="Ex. commandes, photos, paramètres…" aria-label="Rechercher une rubrique" autocomplete="off" data-topbar-query></label>
    <p class="stb-search-status" data-topbar-search-status role="status" aria-live="polite"></p><nav class="stb-search-results" data-topbar-results aria-label="Rubriques trouvées"></nav>
    <footer>Utilisez les flèches pour parcourir les résultats, Entrée pour ouvrir et Échap pour fermer.</footer>
</dialog>
<dialog class="stb-drawer" id="topbar-settings-dialog" aria-labelledby="topbar-settings-title">
    <header><div><small>Votre espace</small><h2 id="topbar-settings-title">Accès rapides</h2></div><button type="button" class="stb-icon" data-close-topbar-dialog data-local-control aria-label="Fermer les accès rapides"><i class="fas fa-times" aria-hidden="true"></i></button></header>
    <p class="stb-drawer-intro">Retrouvez les réglages et les outils de votre vitrine.</p>
    @foreach([
        ['admin.settings.edit','fa-sliders-h','Paramètres du site','Identité et coordonnées'],
        ['admin.storefront-header.edit','fa-heading','En-tête de la vitrine','Textes, boutons et navigation'],
        ['admin.header-media.index','fa-photo-video','Photos et vidéos','Choisir le média de l’accueil'],
        ['admin.stylistes.index','fa-user','Stylistes','Présenter les créateurs'],
        ['admin.guide.index','fa-book-open','Guide d’utilisation','Apprendre à utiliser l’application'],
    ] as [$route, $icon, $title, $description])
        <a class="stb-menu-link" href="{{ route($route) }}"><span class="stb-menu-icon"><i class="fas {{ $icon }}" aria-hidden="true"></i></span><span><strong>{{ $title }}</strong><small>{{ $description }}</small></span><i class="fas fa-chevron-right stb-link-arrow" aria-hidden="true"></i></a>
    @endforeach
    <a class="stb-drawer-public" href="{{ url('/') }}" target="_blank" rel="noopener">Voir la vitrine <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
</dialog>
