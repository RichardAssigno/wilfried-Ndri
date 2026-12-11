<header class="stb-panel-heading"><div><strong id="topbar-notifications-title">Notifications</strong><small>{{ $notifications['count'] ? $notifications['count'].' élément(s) à consulter' : 'Votre suivi est à jour' }}</small></div><i class="fas fa-bell" aria-hidden="true"></i></header>
<div class="stb-notification-list">
    @if($notifications['count'] === 0)
        <div class="stb-empty"><span><i class="fas fa-check" aria-hidden="true"></i></span><strong>Tout est à jour</strong><p>Aucune nouvelle commande ni aucun message non lu.</p></div>
    @endif
    @foreach($notifications['groups'] as $group)
        @if($group['count'])
            <div class="stb-notification-group"><a href="{{ $group['url'] }}">{{ $group['title'] }}</a><span>{{ $group['count'] }}</span></div>
            @foreach($group['items'] as $item)
                <a class="stb-menu-link" href="{{ $item['url'] }}"><span class="stb-menu-icon"><i class="fas {{ $group['icon'] }}" aria-hidden="true"></i></span><span><strong>{{ $item['title'] }}</strong><small>{{ $item['description'] }}</small></span><i class="fas fa-chevron-right stb-link-arrow" aria-hidden="true"></i></a>
            @endforeach
            @if($group['count'] > count($group['items']))<a class="stb-view-all" href="{{ $group['url'] }}">Tout voir <i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
        @endif
    @endforeach
</div>
