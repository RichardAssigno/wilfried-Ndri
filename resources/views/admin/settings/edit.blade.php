@extends('admin.layouts.app')

@section('title', 'Paramètres du site')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
    @csrf
    <div class="grid gap-6 xl:grid-cols-3">
        <x-admin.card class="space-y-5 xl:col-span-2">
            <h2 class="font-serif text-2xl">Identité & coordonnées</h2>
            @foreach($fields as $key => $label)
                @php $value = $settings->get($key)?->value; @endphp
                @if(in_array($key, ['short_description', 'about_text', 'victory_text']))
                    <x-admin.textarea name="values[{{ $key }}]" :label="$label" :value="$value" rows="5"/>
                @else
                    <x-admin.input name="values[{{ $key }}]" :label="$label" :value="$value"/>
                @endif
            @endforeach
            <x-admin.button type="submit" variant="gold">Enregistrer les paramètres</x-admin.button>
        </x-admin.card>

        <div class="space-y-6">
            @foreach([
                'hero_image' => ['Image hero', 'Image principale affichée derrière le contenu du hero.', 'object-cover'],
                'logo' => ['Logo unique', 'Utilisé sur la vitrine, le back-office, la connexion admin et comme favicon.', 'object-contain bg-stone-50 p-3'],
            ] as $key => [$label, $help, $previewClass])
                <x-admin.card>
                    <p class="mb-1 text-xs font-bold uppercase tracking-wider text-stone-500">{{ $label }}</p>
                    <p class="mb-3 text-xs leading-5 text-stone-400">{{ $help }}</p>
                    @php
                        $value = $settings->get($key)?->value;
                        $url = \App\Support\PublicMedia::url($value);
                    @endphp
                    @if($url)
                        <img src="{{ $url }}" alt="" class="mb-4 h-40 w-full rounded-xl {{ $previewClass }}">
                    @endif
                    <input type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp" class="text-sm">
                    @error($key)
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-stone-400">JPG, PNG, WEBP · max 2 Mo</p>
                </x-admin.card>
            @endforeach
        </div>
    </div>
</form>
@endsection
