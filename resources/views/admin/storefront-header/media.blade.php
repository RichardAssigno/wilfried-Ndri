@extends('admin.layouts.app')
@section('title', 'Photos et vidéos de l’en-tête')
@section('content')
<div class="sgi-header-intro">
    <div><h2>Choisissez la création à la une</h2><p>{{ $items->count() }} média(s) conservé(s). Un seul média actif dans l’en-tête.</p></div>
    <div class="sgi-media-top-actions"><a href="{{ route('admin.storefront-header.edit') }}" class="btn btn-light">Modifier les textes de l’en-tête</a><a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light">Voir la vitrine <i class="fas fa-external-link-alt" aria-hidden="true"></i></a></div>
</div>
<form method="POST" action="{{ route('admin.header-media.store') }}" enctype="multipart/form-data" class="sgi-form sgi-header-form sgi-media-upload" data-header-form data-header-library-form>
    @csrf
    <x-admin.form-section title="Ajouter une photo ou une vidéo" description="Les ajouts complètent votre liste. Activez ensuite le média de votre choix." icon="fa-cloud-upload-alt">
        <div class="sgi-media-upload-fields">
            <x-admin.input name="title" label="Nom du média" placeholder="Ex. Collection Vitraux — film" required maxlength="180"/>
            <x-admin.input name="file" type="file" label="Photo ou vidéo" required accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,.mp4,.webm" data-header-file data-max-mb="100" help="Photo JPG, PNG ou WEBP : 5 Mo max. Vidéo MP4 ou WEBM : 100 Mo max."/>
            <div><x-admin.button type="submit" icon="fa-plus">Ajouter à la liste</x-admin.button></div>
        </div>
        <img class="sgi-media-new-preview" data-header-preview="file-image" alt="Aperçu de la photo à ajouter" hidden>
        <video class="sgi-media-new-preview" data-header-preview="file-video" controls muted playsinline hidden></video>
        <div class="sgi-upload-progress" data-header-status role="status" aria-live="polite" hidden></div>
    </x-admin.form-section>
</form>
<div class="sgi-media-grid">
    @forelse($items as $item)
        @php $active = $item->isActive($values); $url = \App\Support\PublicMedia::url($item->path); @endphp
        <article class="sgi-media-card {{ $active ? 'is-active' : '' }}">
            <div class="sgi-media-visual">
                @if($item->type === 'video')
                    <video src="{{ $url }}" controls muted playsinline preload="metadata" aria-label="{{ $item->title }}"></video>
                @else
                    <img src="{{ $url }}" alt="{{ $item->title }}" loading="lazy">
                @endif
                <span class="sgi-media-type"><i class="fas {{ $item->type === 'video' ? 'fa-film' : 'fa-image' }}" aria-hidden="true"></i> {{ $item->type === 'video' ? 'Vidéo' : 'Photo' }}</span>
            </div>
            <div class="sgi-media-body">
                <h3>{{ $item->title }}</h3>
                <p class="sgi-media-state">@if($active)<span class="sgi-media-active"><i class="fas fa-check-circle" aria-hidden="true"></i> Actif dans l’en-tête</span>@else Disponible @endif</p>
                <div class="sgi-media-actions">
                    @if($active)
                        <button type="button" class="btn btn-success" disabled><i class="fas fa-check" aria-hidden="true"></i> Actif</button>
                    @else
                        <form method="POST" action="{{ route('admin.header-media.activate', $item) }}" data-confirm="Afficher « {{ $item->title }} » dans l’en-tête à la place du média actuel ?" data-confirm-title="Activer ce média" data-confirm-button="Activer" data-confirm-icon="question" data-confirm-color="#312e81">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-primary"><i class="fas fa-play" aria-hidden="true"></i> Activer</button>
                        </form>
                        <form method="POST" action="{{ route('admin.header-media.destroy', $item) }}" data-confirm="Retirer « {{ $item->title }} » de la liste des médias de l’en-tête ?" data-confirm-title="Retirer ce média" data-confirm-button="Retirer">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" aria-label="Retirer {{ $item->title }}"><i class="fas fa-trash-alt" aria-hidden="true"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="sgi-media-empty"><i class="fas fa-photo-video" aria-hidden="true"></i><h3>Votre liste est prête à accueillir vos créations</h3><p>Ajoutez une photo ou une vidéo ci-dessus, puis cliquez sur « Activer ».</p></div>
    @endforelse
</div>
@endsection
