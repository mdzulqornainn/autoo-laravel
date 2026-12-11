<x-app-layout title="Profil">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-10 px-page-margin pb-section pt-6">
        <x-heading light="Profil" bold="Saya" />
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="card p-8">@include('profile.partials.update-profile-information-form')</div>
            <div class="card p-8">@include('profile.partials.update-password-form')</div>
        </div>
    </section>
</x-app-layout>
