<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">{{ __('Profile') }}</h2>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">
        <p class="max-w-2xl text-sm text-slate-400">
            Gérez les informations du compte, le mot de passe et la suppression définitive du profil.
        </p>

        <div class="glass-card card-glow rounded-2xl p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="glass-card card-glow rounded-2xl p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="glass-card rounded-2xl border border-rose-500/20 bg-rose-950/10 p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
