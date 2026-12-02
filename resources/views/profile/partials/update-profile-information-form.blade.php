{{-- Secção principal do formulário de dados do perfil --}}
<section>
    <header>
        {{-- Título da secção integrado com o tema global --}}
        <h2 class="text-lg font-extrabold uppercase tracking-wide ft-title">
            {{ __('Profile Information') }}
        </h2>

        {{-- Descrição integrada com o tema global --}}
        <p class="mt-1 text-sm ft-muted">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    {{-- Formulário oculto usado apenas para reenviar o email de verificação, se necessário --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Formulário principal que envia as alterações do perfil (PATCH) --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6 ft-profile-form">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" class="ft-title" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full rounded-xl"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="ft-title" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full rounded-xl"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Bloco mostrado apenas se o email ainda não estiver verificado --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 ft-muted">
                        {{ __('Your email address is unverified.') }}

                        {{-- Botão que submete o formulário #send-verification acima --}}
                        <button
                            form="send-verification"
                            class="underline text-sm ft-title hover:opacity-80 rounded-md focus:outline-none"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    {{-- Aviso de que um novo link de verificação foi enviado --}}
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm ft-accent-workouts">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Rodapé do formulário com o botão guardar e a mensagem "Saved." --}}
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            {{-- Mensagem temporária com Alpine.js que desaparece após 2 segundos (2000 ms) --}}
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm ft-muted"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

<style>
    /* Garante que os inputs desta secção seguem sempre o tema ativo (dark / light) */
    .ft-profile-form input[type="text"],
    .ft-profile-form input[type="email"] {
        background-color: var(--ft-bg-soft) !important;
        color: var(--ft-text-main) !important;
        border: 1px solid var(--ft-border) !important;
    }

    .ft-profile-form input[type="text"]:focus,
    .ft-profile-form input[type="email"]:focus {
        border-color: var(--ft-accent-meals) !important;
        outline: none !important;
    }
</style>