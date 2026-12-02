{{-- Secção principal do formulário de dados do perfil --}}
<section>
    <header>
        {{-- Título da secção integrado com o tema global --}}
        <h2 class="text-lg font-extrabold uppercase tracking-wide ft-title">
            {{ __('Profile Information') }}
        </h2>

        {{-- Descrição integrada com o tema global --}}
        <p class="mt-1 text-sm ft-muted">
            {{ __("Update your account's profile information, physical stats, and daily calorie target.") }}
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

        {{-- Dados físicos e objetivos de treino/nutrição --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="sex" :value="__('Sex')" class="ft-title" />
                <select
                    id="sex"
                    name="sex"
                    class="mt-1 block w-full rounded-xl"
                >
                    <option value="">{{ __('Select sex') }}</option>
                    <option value="male" @selected(old('sex', $user->sex) === 'male')>{{ __('Male') }}</option>
                    <option value="female" @selected(old('sex', $user->sex) === 'female')>{{ __('Female') }}</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('sex')" />
            </div>

            <div>
                <x-input-label for="age" :value="__('Age (years)')" class="ft-title" />
                <x-text-input
                    id="age"
                    name="age"
                    type="number"
                    min="10"
                    max="120"
                    class="mt-1 block w-full rounded-xl"
                    :value="old('age', $user->age)"
                    placeholder="25"
                />
                <x-input-error class="mt-2" :messages="$errors->get('age')" />
            </div>

            <div>
                <x-input-label for="height_cm" :value="__('Height (cm)')" class="ft-title" />
                <x-text-input
                    id="height_cm"
                    name="height_cm"
                    type="number"
                    step="0.1"
                    min="50"
                    max="300"
                    class="mt-1 block w-full rounded-xl"
                    :value="old('height_cm', $user->height_cm)"
                    placeholder="175"
                />
                <x-input-error class="mt-2" :messages="$errors->get('height_cm')" />
            </div>

            <div>
                <x-input-label for="weight_kg" :value="__('Weight (kg)')" class="ft-title" />
                <x-text-input
                    id="weight_kg"
                    name="weight_kg"
                    type="number"
                    step="0.1"
                    min="20"
                    max="500"
                    class="mt-1 block w-full rounded-xl"
                    :value="old('weight_kg', $user->weight_kg)"
                    placeholder="75.0"
                />
                <x-input-error class="mt-2" :messages="$errors->get('weight_kg')" />
            </div>

            <div>
                <x-input-label for="goal" :value="__('Primary Goal')" class="ft-title" />
                <select
                    id="goal"
                    name="goal"
                    class="mt-1 block w-full rounded-xl"
                >
                    <option value="">{{ __('Select goal') }}</option>
                    <option value="lose_fat" @selected(old('goal', $user->goal) === 'lose_fat')>{{ __('Lose Fat') }}</option>
                    <option value="maintain" @selected(old('goal', $user->goal) === 'maintain')>{{ __('Maintain') }}</option>
                    <option value="muscle_gain" @selected(old('goal', $user->goal) === 'muscle_gain')>{{ __('Muscle Gain') }}</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('goal')" />
            </div>

            <div>
                <x-input-label for="activity_level" :value="__('Activity Level')" class="ft-title" />
                <select
                    id="activity_level"
                    name="activity_level"
                    class="mt-1 block w-full rounded-xl"
                >
                    <option value="">{{ __('Select activity level') }}</option>
                    <option value="sedentary" @selected(old('activity_level', $user->activity_level) === 'sedentary')>{{ __('Sedentary') }}</option>
                    <option value="light" @selected(old('activity_level', $user->activity_level) === 'light')>{{ __('Light') }}</option>
                    <option value="moderate" @selected(old('activity_level', $user->activity_level) === 'moderate')>{{ __('Moderate') }}</option>
                    <option value="active" @selected(old('activity_level', $user->activity_level) === 'active')>{{ __('Active') }}</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('activity_level')" />
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between gap-2">
                <x-input-label for="daily_calorie_target" :value="__('Daily Calorie Target (kcal)')" class="ft-title" />

                <button
                    type="button"
                    onclick="calculateFitTrackCalories()"
                    class="px-3 py-1 rounded-lg text-xs font-extrabold uppercase tracking-wider cursor-pointer ft-calc-btn"
                >
                    {{ __('Calculate') }}
                </button>
            </div>

            <x-text-input
                id="daily_calorie_target"
                name="daily_calorie_target"
                type="number"
                min="800"
                max="10000"
                class="mt-1 block w-full rounded-xl"
                :value="old('daily_calorie_target', $user->daily_calorie_target)"
                placeholder="2200"
            />
            <p id="ft-calorie-hint" class="mt-1.5 text-xs ft-muted">
                {{ __('Calculated via Mifflin-St Jeor using sex, age, height, weight, activity level, and goal — or enter your own value.') }}
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('daily_calorie_target')" />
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
    .ft-profile-form input[type="email"],
    .ft-profile-form input[type="number"],
    .ft-profile-form select {
        background-color: var(--ft-bg-soft) !important;
        color: var(--ft-text-main) !important;
        border: 1px solid var(--ft-border) !important;
    }

    .ft-profile-form input[type="text"]:focus,
    .ft-profile-form input[type="email"]:focus,
    .ft-profile-form input[type="number"]:focus,
    .ft-profile-form select:focus {
        border-color: var(--ft-accent-meals) !important;
        outline: none !important;
    }

    .ft-calc-btn {
        background-color: var(--ft-bg-soft);
        color: var(--ft-accent-meals);
        border: 1px solid var(--ft-border);
        transition: border-color 0.2s ease, opacity 0.2s ease;
    }

    .ft-calc-btn:hover {
        border-color: var(--ft-accent-meals);
        opacity: 0.9;
    }
</style>

<script>
    function calculateFitTrackCalories() {
        const sex = document.getElementById('sex')?.value;
        const age = parseFloat(document.getElementById('age')?.value);
        const height = parseFloat(document.getElementById('height_cm')?.value);
        const weight = parseFloat(document.getElementById('weight_kg')?.value);
        const activity = document.getElementById('activity_level')?.value || 'moderate';
        const goal = document.getElementById('goal')?.value || 'maintain';

        const targetInput = document.getElementById('daily_calorie_target');
        const hint = document.getElementById('ft-calorie-hint');

        if (!sex || isNaN(age) || isNaN(height) || isNaN(weight) || age <= 0 || height <= 0 || weight <= 0) {
            if (hint) {
                hint.textContent = 'Fill in sex, age, height, and weight first to calculate daily calories.';
            }
            return;
        }

        const sexOffset = sex === 'male' ? 5 : -161;
        const bmr = (10 * weight) + (6.25 * height) - (5 * age) + sexOffset;

        const activityFactors = {
            sedentary: 1.2,
            light: 1.375,
            moderate: 1.55,
            active: 1.725,
        };

        const goalMultipliers = {
            lose_fat: 0.85,
            maintain: 1.0,
            muscle_gain: 1.15,
        };

        const tdee = bmr * (activityFactors[activity] ?? 1.55);
        const calories = Math.round(tdee * (goalMultipliers[goal] ?? 1.0));

        if (targetInput) {
            targetInput.value = calories;
        }

        if (hint) {
            hint.textContent = `Estimated BMR: ${Math.round(bmr)} kcal · Maintenance: ${Math.round(tdee)} kcal · Target: ${calories} kcal/day.`;
        }
    }
</script>