<div class="flex flex-col gap-6">
    <x-auth.mobile-logo />

    <x-auth.page-title :title="__('Create an account')" />

    <!-- Session Status -->
    <x-cube::auth-session-status class="text-center" :status="session('status')" />

    {{-- Social Signup --}}
    <div class="grid grid-cols-1 gap-3">
        <x-auth.social-provider-button provider="google" />
        <button type="button" class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
            </svg>
            {{ __('Sign up with Apple') }}
        </button>
    </div>

    {{-- Divider --}}
    <x-auth.divider :label="__('or')" />

    <form wire:submit="register" class="flex flex-col gap-5">
        <x-cube::group name="name" label="Full Name" required>
            <x-cube::input class="w-full" type="text" wire:model="name" required />
        </x-cube::group>

        <x-cube::group name="email" label="Email" required>
            <x-cube::input class="w-full" type="email" wire:model="email" placeholder="{{ __('Enter your email') }}" required />
        </x-cube::group>

        <x-cube::group name="password" label="Password" required>
            <x-cube::input class="w-full" type="password" wire:model="password" required />
        </x-cube::group>

        <x-cube::group name="password_confirmation" label="Confirm Password" required>
            <x-cube::input class="w-full" type="password" wire:model="password_confirmation" required />
        </x-cube::group>

        <x-cube::button class="w-full" variant="primary" type="submit">
            {{ __('Create your account') }}
        </x-cube::button>
    </form>

    <p class="text-center text-sm text-gray-500 dark:text-gray-400">
        {{ __('Already have an account?') }}
        <x-cube::link class="text-sm" :href="route('login')" wire:navigate>{{ __('Log in') }}</x-cube::link>
    </p>
</div>
