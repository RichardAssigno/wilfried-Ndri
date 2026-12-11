@extends('admin.layouts.app')
@section('title', 'Mon compte')
@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" class="sgi-form sgi-form--compact">
    @csrf @method('PUT')
    <div class="sgi-form-stack">
        <x-admin.form-section title="Informations administrateur" description="Les informations associées à votre compte." icon="fa-user">
            <div class="sgi-form-grid sgi-form-grid--two">
                <x-admin.input name="name" label="Nom affiché" :value="$user->name" required/>
                <x-admin.input name="email" label="Adresse e-mail" type="email" :value="$user->email" required/>
            </div>
        </x-admin.form-section>
        <x-admin.form-section title="Mot de passe" description="Laissez ces champs vides pour conserver votre mot de passe actuel." icon="fa-lock">
            <x-admin.input name="current_password" label="Mot de passe actuel" type="password" autocomplete="current-password"/>
            <div class="sgi-form-grid sgi-form-grid--two">
                <x-admin.input name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password"/>
                <x-admin.input name="password_confirmation" label="Confirmer le mot de passe" type="password" autocomplete="new-password"/>
            </div>
        </x-admin.form-section>
    </div>
    <div class="sgi-form-actions"><x-admin.button type="submit" icon="fa-save">Mettre à jour mon compte</x-admin.button></div>
</form>
@endsection