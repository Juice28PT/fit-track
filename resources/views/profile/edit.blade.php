{{-- Usa o layout principal da aplicação --}}
<x-app-layout>

    {{-- Cabeçalho da página: texto claro para contrastar com a faixa escura --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-neutral-100 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    {{-- Área principal com espaçamento vertical --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('warning'))
                <div class="mb-4 rounded-lg bg-amber-100 border border-amber-300 px-4 py-3 text-amber-900">
                    {{ session('warning') }}
                </div>
            @endif

            {{-- Cartão 1: Profile Information --}}
            {{-- bg-[#121212] + border-neutral-800 dá aquele efeito de cartão escuro com borda subtil da 2.ª imagem --}}
            <div class="p-4 sm:p-8 bg-[#121212] border border-neutral-800 shadow sm:rounded-lg text-neutral-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Cartão 2: Update Password --}}
            <div class="p-4 sm:p-8 bg-[#121212] border border-neutral-800 shadow sm:rounded-lg text-neutral-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Cartão 3: Delete User --}}
            <div class="p-4 sm:p-8 bg-[#121212] border border-neutral-800 shadow sm:rounded-lg text-neutral-100">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

</x-app-layout>