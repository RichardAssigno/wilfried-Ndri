@extends(request()->header('X-Admin-Modal') === '1' ? 'admin.layouts.modal' : 'admin.layouts.app')
@section('title', 'Commande #'.$item->id)
@section('content')
@php
    $client = trim($item->prenoms.' '.$item->nom);
    $initials = mb_strtoupper(mb_substr($item->prenoms, 0, 1).mb_substr($item->nom, 0, 1));
    $phone = preg_replace('/\D/', '', $item->telephone);
    $message = rawurlencode("Bonjour {$item->prenoms}, nous vous contactons au sujet de votre commande SOPHIS #{$item->id}.");
    $statusLabels = ['nouvelle' => 'Nouvelle', 'en_traitement' => 'En traitement', 'confirmee' => 'Confirmée', 'terminee' => 'Terminée', 'annulee' => 'Annulée'];
@endphp
<section class="sgi-order-detail" data-admin-detail data-modal-title="Commande #{{ $item->id }}" data-modal-description="{{ $client }} · Reçue le {{ $item->created_at->format('d/m/Y à H:i') }}" data-modal-icon="fa-shopping-bag">
    <div class="sgi-order-summary" aria-label="Résumé de la commande">
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
            <div><small>Référence</small><strong>Commande #{{ $item->id }}</strong></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
            <div><small>Reçue le</small><time datetime="{{ $item->created_at->toIso8601String() }}">{{ $item->created_at->format('d/m/Y à H:i') }}</time></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-tasks" aria-hidden="true"></i></span>
            <div><small>Statut</small><x-admin.badge :status="$item->statut"/></div>
        </div>
        <div class="sgi-order-summary-item">
            <span class="sgi-order-summary-icon"><i class="fas fa-clock" aria-hidden="true"></i></span>
            <div><small>Priorité</small><span class="sgi-order-priority {{ $item->urgence ? 'sgi-order-priority--urgent' : '' }}">@if($item->urgence)<i class="fas fa-bolt" aria-hidden="true"></i>@endif{{ $item->urgence ? 'Urgente' : 'Normale' }}</span></div>
        </div>
    </div>

    <div class="sgi-order-layout">
        <div class="sgi-order-stack">
            <section class="sgi-order-card sgi-order-card--client" aria-labelledby="order-client-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-user" aria-hidden="true"></i></span>
                    <div><h2 id="order-client-title">Coordonnées du client</h2><p>Les informations pour suivre sa demande.</p></div>
                </header>
                <div class="sgi-order-client">
                    <span class="sgi-order-avatar" aria-hidden="true">{{ $initials }}</span>
                    <div><strong>{{ $client }}</strong><small>Client</small></div>
                </div>
                <dl class="sgi-order-fields sgi-order-fields--contact">
                    <div><dt><i class="fas fa-phone" aria-hidden="true"></i>Téléphone</dt><dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $item->telephone) }}">{{ $item->telephone }}</a></dd></div>
                    <div><dt><i class="fas fa-envelope" aria-hidden="true"></i>E-mail</dt><dd>@if($item->email)<a href="mailto:{{ $item->email }}">{{ $item->email }}</a>@else Non renseigné @endif</dd></div>
                </dl>
            </section>

            <section class="sgi-order-card" aria-labelledby="order-creation-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-tshirt" aria-hidden="true"></i></span>
                    <div><h2 id="order-creation-title">Création et confection</h2><p>Le modèle et les préférences du client.</p></div>
                </header>
                <dl class="sgi-order-fields">
                    @foreach([
                        ['Modèle', $item->modele?->nom ?? 'Sur mesure'],
                        ['Catégorie', $item->categorie ?: 'Non précisée'],
                        ['Taille', $item->taille],
                        ['Quantité', $item->quantite],
                        ['Couleur souhaitée', $item->couleur],
                    ] as [$label, $value])
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </section>

            <section class="sgi-order-card" aria-labelledby="order-message-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-comment-alt" aria-hidden="true"></i></span>
                    <div><h2 id="order-message-title">Message du client</h2><p>Précisions et demandes particulières.</p></div>
                </header>
                <p class="sgi-order-message">{{ $item->message ?: 'Aucune précision ajoutée par le client.' }}</p>
            </section>
        </div>

        <aside class="sgi-order-stack admin-no-print" aria-label="Suivi de la commande">
            <section class="sgi-order-card" aria-labelledby="order-treatment-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-clipboard-check" aria-hidden="true"></i></span>
                    <div><h2 id="order-treatment-title">Traitement</h2><p>Actualisez l’avancement de la commande.</p></div>
                </header>
                <form method="POST" action="{{ route('admin.commandes.update', $item) }}" class="sgi-order-treatment">
                    @csrf
                    @method('PUT')
                    <x-admin.select name="statut" label="Statut de la commande">
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected($item->statut === $status)>{{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </x-admin.select>
                    <x-admin.button type="submit" icon="fa-save">Mettre à jour</x-admin.button>
                </form>
            </section>
            <section class="sgi-order-card" aria-labelledby="order-actions-title">
                <header class="sgi-order-heading">
                    <span><i class="fas fa-comment-dots" aria-hidden="true"></i></span>
                    <div><h2 id="order-actions-title">Actions</h2><p>Échangez avec le client ou imprimez sa demande.</p></div>
                </header>
                <div class="sgi-order-actions">
                    <a target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $phone }}?text={{ $message }}" class="btn btn-success"><i class="fas fa-comment-dots" aria-hidden="true"></i>Contacter sur WhatsApp</a>
                    <button type="button" onclick="window.print()" class="btn btn-light"><i class="fas fa-print" aria-hidden="true"></i>Imprimer la commande</button>
                </div>
            </section>
        </aside>
    </div>
</section>
@endsection
