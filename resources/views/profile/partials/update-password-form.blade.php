{{-- Secção do formulário de alteração de palavra-passe --}}
<section>
    <header>
        {{-- Título da secção em branco (antes era text-gray-900) --}}
        <h2 class="text-lg font-medium white:text-dark dark:text-white">
            {{ __('Update Password') }}
        </h2>

        {{-- Texto descritivo em cinzento claro para boa leitura sobre o fundo escuro --}}
        <p class="mt-1 text-sm text-neutral-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    {{-- Formulário que envia a nova palavra-passe através do método PUT --}}
    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        {{-- Campo: Palavra-passe atual --}}
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-neutral-300" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            {{-- Mostra erros de validação específicos do bag "updatePassword" --}}
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- Campo: Nova palavra-passe --}}
        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-neutral-300" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        {{-- Campo: Confirmar nova palavra-passe --}}
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="text-neutral-300" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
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
                    class="text-sm text-neutral-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>