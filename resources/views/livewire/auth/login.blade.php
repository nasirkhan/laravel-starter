<div class="flex flex-col gap-6">
    <x-auth.mobile-logo />

    <x-auth.page-title :title="__('Welcome back')" />

    <!-- Session Status -->
    <x-cube::auth-session-status class="text-center" :status="session('status')" />

    @if (config('services.google.active') || config('services.facebook.active') || config('services.github.active'))
        <x-auth.divider :label="__('Social Login')" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @if (config('services.google.active'))
                <x-auth.social-provider-button provider="google" />
            @endif

            @if (config('services.facebook.active'))
                <x-auth.social-provider-button provider="facebook" />
            @endif

            @if (config('services.github.active'))
                <x-auth.social-provider-button provider="github" />
            @endif
        </div>

        <x-auth.divider :label="__('or')" />
    @endif

    <form wire:submit="login" class="flex flex-col gap-5">
        {{-- Email Address --}}
        <x-cube::group name="email" label="Email" required>
            <x-cube::input class="w-full" type="email" wire:model="email" placeholder="{{ __('Enter your email') }}" required />
        </x-cube::group>

        {{-- Password --}}
        <x-cube::group name="password" label="Password" required>
            <x-cube::input class="w-full" type="password" wire:model="password" required />
        </x-cube::group>

        <div class="flex items-center justify-between">
            <x-cube::checkbox wire:model="remember">{{ __('Remember me') }}</x-cube::checkbox>

            @if (Route::has('password.request'))
                <x-cube::link class="text-sm dark:text-gray-400" :href="route('password.request')" wire:navigate>
                    {{ __('Forgot password?') }}
                </x-cube::link>
            @endif
        </div>

        <x-cube::button class="w-full" variant="primary" type="submit">
            {{ __('Sign in to your account') }}
        </x-cube::button>
    </form>

    @if (Route::has('register'))
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            {{ __("Don't have an account yet?") }}
            <x-cube::link :href="route('register')" wire:navigate>{{ __('Sign up here') }}</x-cube::link>
        </p>
    @endif
</div>
