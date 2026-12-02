{{-- Secção principal de eliminação de conta com espaçamento vertical entre elementos --}}
<section class="space-y-6 ft-delete-section">
    <header>
        {{-- Título da secção integrado com o tema global --}}
        <h2 class="text-lg font-extrabold uppercase tracking-wide ft-title">
            {{ __('Delete Account') }}
        </h2>

        {{-- Aviso sobre a perda permanente de dados --}}
        <p class="mt-1 text-sm ft-muted">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    {{-- Botão que dispara o evento Alpine.js para abrir o modal "confirm-user-deletion" --}}
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Delete Account') }}</x-danger-button>

    {{-- Modal de confirmação (abre automaticamente se houver erros de validação em userDeletion) --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        {{-- Formulário dentro do modal ligado às variáveis globais do tema --}}
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 ft-modal-card">
            @csrf
            @method('delete')

            {{-- Pergunta de confirmação em destaque --}}
            <h2 class="text-lg font-extrabold ft-title">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            {{-- Explicação adicional sobre a confirmação com palavra-passe --}}
            <p class="mt-1 text-sm ft-muted">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            {{-- Campo da palavra-passe para confirmar a eliminação --}}
            <div class="mt-6">
                {{-- Label oculta visualmente (sr-only) mas acessível a leitores de ecrã --}}
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 rounded-xl"
                    placeholder="{{ __('Password') }}"
                />

                {{-- Erros de validação específicos do bag "userDeletion" --}}
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            {{-- Botões para cancelar (fecha o modal via Alpine.js) ou confirmar a eliminação --}}
            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>

<style>
    /* Garante que o formulário dentro do modal acompanha o tema ativo (dark / light) */
    .ft-modal-card {
        background-color: var(--ft-bg-card) !important;
        color: var(--ft-text-main) !important;
        border: 1px solid var(--ft-border);
    }

    /* Garante que o input de password dentro do modal não fica branco */
    .ft-delete-section input[type="password"] {
        background-color: var(--ft-bg-soft) !important;
        color: var(--ft-text-main) !important;
        border: 1px solid var(--ft-border) !important;
    }

    .ft-delete-section input[type="password"]:focus {
        border-color: var(--ft-accent-meals) !important;
        outline: none !important;
    }
</style>