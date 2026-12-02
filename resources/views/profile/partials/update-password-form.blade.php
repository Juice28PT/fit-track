{{-- Secção do formulário de alteração de palavra-passe --}}
<section class="ft-password-section">
    <header>
        {{-- Título da secção integrado com o tema global --}}
        <h2 class="text-lg font-extrabold uppercase tracking-wide ft-title">
            {{ __('Update Password') }}
        </h2>

        {{-- Texto descritivo integrado com o tema global --}}
        <p class="mt-1 text-sm ft-muted">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    {{-- Formulário que envia a nova palavra-passe através do método PUT --}}
    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        {{-- Campo: Palavra-passe atual --}}
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="ft-title" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl" autocomplete="current-password" />
            {{-- Mostra erros de validação específicos do bag "updatePassword" --}}
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- Campo: Nova palavra-passe --}}
        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="ft-title" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        {{-- Campo: Confirmar nova palavra-passe --}}
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="ft-title" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Botão de guardar e mensagem temporária de confirmação --}}
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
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
    /* Garante que os campos de palavra-passe seguem o tema ativo (dark / light) */
    .ft-password-section input[type="password"] {
        background-color: var(--ft-bg-soft) !important;
        color: var(--ft-text-main) !important;
        border: 1px solid var(--ft-border) !important;
    }

    .ft-password-section input[type="password"]:focus {
        border-color: var(--ft-accent-meals) !important;
        outline: none !important;
    }
</style>