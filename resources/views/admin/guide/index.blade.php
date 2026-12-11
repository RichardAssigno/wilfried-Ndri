@extends('admin.layouts.app')
@section('title', 'Guide d’utilisation')
@php $topics = \App\Support\AdminGuide::topics(); @endphp
@section('content')
<div class="sg-guide" data-admin-guide>
    <section class="sg-guide-welcome" aria-labelledby="guide-welcome-title">
        <div class="sg-guide-welcome-copy">
            <span class="sg-guide-eyebrow"><i class="fas fa-book-open" aria-hidden="true"></i> Votre aide au quotidien</span>
            <h2 id="guide-welcome-title">Prenez en main votre site,<br>un geste à la fois.</h2>
            <p>Aucune connaissance en informatique n’est nécessaire. Choisissez ce que vous voulez faire et suivez les étapes à votre rythme.</p>
            <a href="#guide-premiers-pas" data-guide-topic="premiers-pas" class="btn btn-primary">Je découvre l’application <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="sg-guide-welcome-note"><span aria-hidden="true">01</span><strong>Ouvrez une rubrique</strong><p>Lisez les étapes, puis utilisez le lien pour accéder à l’écran concerné. Le guide reste disponible dans le menu.</p></div>
    </section>

    <div class="sg-guide-tools">
        <div class="sg-guide-search-wrap"><label for="guide-search">Que souhaitez-vous faire ?</label><div class="sg-guide-search"><i class="fas fa-search" aria-hidden="true"></i><input id="guide-search" type="search" placeholder="Ex. photo, commande, mot de passe…" aria-controls="guide-topics" data-guide-search><button type="button" data-guide-clear hidden>Effacer</button></div></div>
        <button type="button" class="btn btn-light" data-guide-print><i class="fas fa-print" aria-hidden="true"></i> Imprimer le guide</button>
    </div>
    <p class="sg-guide-results" role="status" aria-live="polite" data-guide-results>{{ count($topics) }} rubriques pour vous accompagner.</p>
    <div class="sg-guide-layout">
        <nav class="sg-guide-toc" aria-label="Sommaire du guide">
            <h2>Dans ce guide</h2>
            @foreach($topics as $topic)
                <a href="#guide-{{ $topic['id'] }}" data-guide-topic="{{ $topic['id'] }}"><i class="fas {{ $topic['icon'] }}" aria-hidden="true"></i><span>{{ $topic['title'] }}</span></a>
            @endforeach
        </nav>
        <div class="sg-guide-topics" id="guide-topics">
            <div class="sg-guide-empty" data-guide-empty hidden><i class="fas fa-search" aria-hidden="true"></i><h2>Aucune rubrique trouvée</h2><p>Essayez un mot plus simple, comme « photo » ou « client », ou effacez votre recherche pour voir tout le guide.</p></div>
            @foreach($topics as $topic)
                <details class="sg-guide-topic" id="guide-{{ $topic['id'] }}" data-guide-section="{{ $topic['id'] }}" @if($loop->first) open @endif>
                    <summary><span class="sg-guide-topic-icon"><i class="fas {{ $topic['icon'] }}" aria-hidden="true"></i></span><h2>{{ $topic['title'] }}</h2><span class="sg-guide-chevron" aria-hidden="true"><i class="fas fa-chevron-down"></i></span></summary>
                    <div class="sg-guide-topic-body">
                        <p class="sg-guide-intro">{{ $topic['intro'] }}</p>
                        <ol class="sg-guide-steps">
                            @foreach($topic['steps'] as $step)<li>{{ $step }}</li>@endforeach
                        </ol>
                        @if(isset($topic['tip']))<div class="sg-guide-tip"><i class="fas fa-lightbulb" aria-hidden="true"></i><div><strong>À retenir</strong><p>{{ $topic['tip'] }}</p></div></div>@endif
                        @if(isset($topic['route']))<a href="{{ route($topic['route']) }}" class="sg-guide-open">{{ $topic['link'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                    </div>
                </details>
            @endforeach
        </div>
    </div>
    <p class="sg-guide-footer"><i class="fas fa-info-circle" aria-hidden="true"></i> Pour vérifier vos changements, attendez le message de réussite puis consultez « Voir le site public » dans le menu.</p>
</div>
@endsection
@push('scripts')
    <script src="{{ asset('admin-sgi/guide.js') }}?v={{ filemtime(public_path('admin-sgi/guide.js')) }}" defer></script>
@endpush
