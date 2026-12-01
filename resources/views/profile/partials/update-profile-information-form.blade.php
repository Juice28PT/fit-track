{{-- Secção principal do formulário de dados do perfil --}}
<section>
    <header>
        {{-- Título da secção em branco (antes era text-gray-900, que ficava escuro no fundo preto) --}}
        <h2 class="text-lg font-medium white:text-dark dark:text-white">
            {{ __('Profile Information') }}
        </h2>

        {{-- Descrição em cinzento claro para boa leitura sobre fundo escuro --}}
        <p class="mt-1 text-sm text-neutral-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    {{-- Formulário oculto usado apenas para reenviar o email de verificação, se necessário --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Formulário principal que envia as alterações do perfil (PATCH) --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            {{-- Label do campo Name (text-neutral-300 ajuda a manter legível no tema escuro) --}}
            <x-input-label for="name" :value="__('Name')" class="text-neutral-300" />

            {{-- Campo de texto Name: adicionamos bg-[#0b0d10], text-white e border-[#2b3038] --}}
            {{-- para o input não ficar branco caso o componente text-input não tenha dark mode --}}
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full bg-[#0b0d10] text-white border-[#2b3038] placeholder-neutral-500 focus:border-neutral-500 focus:ring-neutral-500"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            {{-- Mensagens de erro de validação do campo Name --}}
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            {{-- Label do campo Email --}}
            <x-input-label for="email" :value="__('Email')" class="text-neutral-300" />

            {{-- Campo de texto Email no mesmo estilo escuro --}}
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full bg-[#0b0d10] text-white border-[#2b3038] placeholder-neutral-500 focus:border-neutral-500 focus:ring-neutral-500"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Bloco mostrado apenas se o email ainda não estiver verificado --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-neutral-300">
                        {{ __('Your email address is unverified.') }}

                        {{-- Botão que submete o formulário #send-verification acima --}}
                        <button
                            form="send-verification"
                            class="underline text-sm text-neutral-400 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-neutral-500"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    {{-- Aviso de que um novo link de verificação foi enviado --}}
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-400">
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
                    class="text-sm text-neutral-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>