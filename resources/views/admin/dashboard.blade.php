@extends('admin.layouts.app')
@section('title', 'Tableau de bord')

@push('head')
    <link rel="stylesheet" href="{{ asset('admin-sgi/dashboard.css') }}?v={{ filemtime(public_path('admin-sgi/dashboard.css')) }}">
@endpush

@section('content')
    @php
        $etats = [
            ['nouvelle', 'Nouvelles commandes', '#ff902b'],
            ['en_traitement', 'En traitement', '#5b5fc7'],
            ['confirmee', 'Commandes confirmées', '#27c24c'],
            ['terminee', 'Commandes terminées', '#23b7e5'],
            ['annulee', 'Commandes annulées', '#f05050'],
        ];
        $libelles = array_column($etats, 1, 0);
        $couleurs = array_column($etats, 2, 0);
    @endphp
    <div class="sd-dashboard">
        <div class="sg-guide-dashboard-link">
            <div><strong>Vous utilisez l’application pour la première fois ?</strong><p>Le guide vous accompagne pas à pas pour publier vos créations et suivre vos clients.</p></div>
            <a href="{{ route('admin.guide.index') }}">Ouvrir le guide <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="sd-kpi-grid" aria-label="Indicateurs des commandes">
            @foreach($etats as [$statut, $libelle, $couleur])
                <a class="sd-kpi" style="--kpi-color: {{ $couleur }}" href="{{ route('admin.commandes.index', ['statut' => $statut]) }}">
                    <div class="sd-kpi-label">{{ $libelle }}</div>
                    <div class="sd-kpi-value">{{ number_format($compteurs[$statut] ?? 0, 0, ',', ' ') }}</div>
                    <small>Consulter les commandes</small>
                </a>
            @endforeach
            <div class="sd-kpi" style="--kpi-color: #7266ba">
                <div class="sd-kpi-label">Commandes du mois</div>
                <div class="sd-kpi-value">{{ number_format($mensuel, 0, ',', ' ') }}</div>
                <small>{{ now()->locale('fr')->translatedFormat('F Y') }}</small>
            </div>
        </div>

        <div class="sd-kpi-grid sd-kpi-grid--summary" aria-label="Statistiques de l’activité">
            <a class="sd-kpi" style="--kpi-color: #5b5fc7" href="{{ route('admin.modeles.index') }}">
                <div class="sd-kpi-label">Modèles publiés</div>
                <div class="sd-kpi-value">{{ number_format($modelesPublies, 0, ',', ' ') }}</div>
                <small>{{ number_format($totalModeles, 0, ',', ' ') }} modèle(s) dans le catalogue</small>
            </a>
            <a class="sd-kpi" style="--kpi-color: #23b7e5" href="{{ route('admin.commandes.index') }}">
                <div class="sd-kpi-label">Total des commandes</div>
                <div class="sd-kpi-value">{{ number_format($totalCommandes, 0, ',', ' ') }}</div>
                <small>Depuis le début du suivi</small>
            </a>
            <div class="sd-kpi" style="--kpi-color: #27c24c">
                <div class="sd-kpi-label">Taux de finalisation</div>
                <div class="sd-kpi-value">{{ $tauxFinalisation === null ? '—' : number_format($tauxFinalisation, 1, ',', ' ').' %' }}</div>
                <small>Part des commandes terminées</small>
            </div>
            <a class="sd-kpi" style="--kpi-color: #ff902b" href="{{ route('admin.contacts.index') }}">
                <div class="sd-kpi-label">Messages non lus</div>
                <div class="sd-kpi-value">{{ number_format($messagesNonLus, 0, ',', ' ') }}</div>
                <small>Demandes de contact à consulter</small>
            </a>
        </div>

        <div class="sd-panel-grid">
            <section class="sd-dash-card" aria-labelledby="sd-evolution-title">
                <header class="sd-card-header"><h2 id="sd-evolution-title">Évolution des commandes et des messages</h2><small>Six derniers mois · mois en cours arrêté à aujourd’hui</small></header>
                <div class="sd-card-body">
                    <div class="sd-chart-legend"><span><i class="sd-chart-dot sd-chart-dot--commandes" aria-hidden="true"></i>Commandes reçues</span><span><i class="sd-chart-dot sd-chart-dot--messages" aria-hidden="true"></i>Messages reçus</span></div>
                    @if($evolution->sum('commandes') + $evolution->sum('messages') > 0)
                        <div class="sd-month-chart" role="group" aria-label="Nombre de commandes et de messages reçus par mois">
                            @foreach($evolution as $mois)
                                <div class="sd-chart-month" role="group" aria-label="{{ $mois['libelle'] }} : {{ $mois['commandes'] }} commande(s), {{ $mois['messages'] }} message(s)">
                                    <div class="sd-chart-bars">
                                        <div class="sd-chart-series" title="{{ $mois['commandes'] }} commande(s)"><span>{{ $mois['commandes'] }}</span><i class="sd-chart-bar sd-chart-bar--commandes" style="height: {{ round($mois['commandes'] / $maximumEvolution * 160, 1) }}px" aria-hidden="true"></i></div>
                                        <div class="sd-chart-series" title="{{ $mois['messages'] }} message(s)"><span>{{ $mois['messages'] }}</span><i class="sd-chart-bar sd-chart-bar--messages" style="height: {{ round($mois['messages'] / $maximumEvolution * 160, 1) }}px" aria-hidden="true"></i></div>
                                    </div>
                                    <div class="sd-chart-month-label">{{ $mois['libelle'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="sd-dash-empty">Aucune commande ni aucun message sur cette période.</p>
                    @endif
                </div>
            </section>
            <section class="sd-dash-card" aria-labelledby="sd-status-title">
                <header class="sd-card-header"><h2 id="sd-status-title">Répartition des commandes</h2><small>{{ number_format($totalCommandes, 0, ',', ' ') }} commande(s) au total</small></header>
                <div class="sd-card-body">
                    @foreach($etats as [$statut, $libelle, $couleur])
                        <div class="sd-status-metric"><div><span>{{ $libelle }}</span><strong>{{ number_format($compteurs[$statut] ?? 0, 0, ',', ' ') }}</strong></div><div class="sd-metric-track"><span style="width: {{ $totalCommandes > 0 ? round(100 * ($compteurs[$statut] ?? 0) / $totalCommandes, 1) : 0 }}%; background: {{ $couleur }}"></span></div></div>
                    @endforeach
                    @if($attenteAncienne > 0)
                        <p class="sd-dash-attente">{{ $attenteAncienne }} commande(s) nouvelle(s) ou en traitement depuis plus de 30 jours.</p>
                    @endif
                </div>
            </section>
        </div>

        <div class="sd-panel-grid sd-panel-grid--recent">
            <section class="sd-dash-card" aria-labelledby="sd-top-title">
                <header class="sd-card-header"><h2 id="sd-top-title">Modèles les plus demandés</h2><small>Cinq premiers · toutes périodes</small></header>
                <div class="sd-card-body">
                    <ol class="sd-top-modeles">
                        @forelse($topModeles as $modele)
                            <li><span class="sd-top-rang">{{ $loop->iteration }}</span><a href="{{ route('admin.commandes.index', ['modele' => $modele->id]) }}">{{ $modele->nom }}</a><strong title="Nombre de commandes">{{ number_format($modele->commandes_count, 0, ',', ' ') }}</strong></li>
                        @empty
                            <li class="sd-dash-empty">Aucun modèle commandé pour le moment.</li>
                        @endforelse
                    </ol>
                </div>
            </section>
            <section class="sd-dash-card" aria-labelledby="sd-recent-title">
                <header class="sd-card-header sd-card-header--actions"><div><h2 id="sd-recent-title">Dernières commandes</h2><small>Dix dernières commandes reçues</small></div><a href="{{ route('admin.commandes.index') }}">Tout voir <span aria-hidden="true">→</span></a></header>
                <div class="sd-table-container">
                    <table id="sd-dashboard-recentes" class="table sd-table" aria-labelledby="sd-recent-title">
                        <thead><tr><th scope="col">Commandée le</th><th scope="col">Client</th><th scope="col">Modèle</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
                        <tbody>
                            @foreach($commandes as $commande)
                                <tr>
                                    <td data-order="{{ $commande->created_at->timestamp }}">{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="sd-cell-name">{{ $commande->prenoms }} {{ $commande->nom }}</td>
                                    <td>{{ $commande->modele?->nom ?? 'Sur mesure' }}</td>
                                    <td><span class="sd-status" style="--status-color: {{ $couleurs[$commande->statut] ?? '#7b7f93' }}"><i aria-hidden="true"></i>{{ $libelles[$commande->statut] ?? ucfirst(str_replace('_', ' ', $commande->statut)) }}</span></td>
                                    <td><a class="sd-row-link" href="{{ route('admin.commandes.show', $commande) }}" data-admin-modal data-modal-title="Commande #{{ $commande->id }}" data-modal-size="modal-xl" aria-label="Ouvrir la commande #{{ $commande->id }}">Ouvrir</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('admin-sgi/dashboard.js') }}?v={{ filemtime(public_path('admin-sgi/dashboard.js')) }}" defer></script>
@endpush
