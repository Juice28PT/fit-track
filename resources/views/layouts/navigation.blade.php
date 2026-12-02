{{-- Barra de navegação principal do Laravel Breeze --}}
{{-- ft-topbar: usa as variáveis CSS globais de tema definidas em layouts/app.blade.php --}}
<nav x-data="{ open: false }" class="ft-topbar border-b">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current ft-nav-logo" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="ft-nav-link">
                        {{ __('Home') }}
                    </x-nav-link>    

                    <x-nav-link :href="route('meals.index')" :active="request()->routeIs('meals')" class="ft-nav-link">
                        {{ __('Meals') }}
                    </x-nav-link>

                    <x-nav-link :href="route('workouts.index')" :active="request()->routeIs('workouts')" class="ft-nav-link">
                        {{ __('Workouts') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Lado direito (Desktop): Botão de Tema + Menu do Utilizador -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                {{-- Botão global para alternar entre Tema Escuro e Tema Claro --}}
                <button
                    type="button"
                    id="theme-toggle-btn"
                    onclick="toggleFitTrackTheme()"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer ft-btn-toggle"
                    title="Alternar entre tema escuro e claro"
                >
                    {{-- Ícone de Sol (visível em modo escuro) --}}
                    <svg id="icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>

                    {{-- Ícone de Lua (visível em modo claro) --}}
                    <svg id="icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>

                    <span id="theme-toggle-label">Light theme</span>
                </button>

                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md ft-nav-trigger focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Telemóvel) -->
            <div class="-me-2 flex items-center sm:hidden gap-2">
                {{-- Atalho do botão de tema também visível em ecrãs pequenos --}}
                <button
                    type="button"
                    onclick="toggleFitTrackTheme()"
                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wider ft-btn-toggle"
                    title="Alternar tema"
                >
                    <span>Tema</span>
                </button>

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md ft-nav-muted focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t ft-nav-border">
            <div class="px-4">
                <div class="font-medium text-base ft-nav-logo">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm ft-nav-muted">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- Regras CSS auxiliares para a barra de navegação acompanhar o tema ativo --}}
<style>
    .ft-nav-logo {
        color: var(--ft-text-main);
    }

    .ft-nav-muted {
        color: var(--ft-text-muted);
    }

    .ft-nav-border {
        border-color: var(--ft-border) !important;
    }

    .ft-nav-trigger {
        background-color: var(--ft-bg-card);
        color: var(--ft-text-muted);
    }

    .ft-nav-trigger:hover {
        color: var(--ft-text-main);
    }

    .ft-nav-link {
        color: var(--ft-text-main) !important;
    }
</style>