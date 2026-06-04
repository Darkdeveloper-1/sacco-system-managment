<x-guest-layout>
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-savings-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Member Registration</h2>
        <p class="text-sm text-gray-500 mt-1">Create your account to access SACCO services</p>
    </div>

    <form method="POST" action="{{ route('member.register.store') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700" />
            <x-text-input id="name" class="block mt-1.5 w-full sacco-input" type="text" name="name" :value="old('name')" required autofocus placeholder="e.g. Jean Pierre Habimana" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" class="text-sm font-medium text-gray-700" />
            <x-text-input id="phone" class="block mt-1.5 w-full sacco-input" type="text" name="phone" :value="old('phone')" required placeholder="e.g. 0788123456" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-sm font-medium text-gray-700" />
            <x-text-input id="email" class="block mt-1.5 w-full sacco-input" type="email" name="email" :value="old('email')" required placeholder="your@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-700" />
            <x-text-input id="password" class="block mt-1.5 w-full sacco-input" type="password" name="password" required placeholder="••••••••" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-medium text-gray-700" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full sacco-input" type="password" name="password_confirmation" required placeholder="••••••••" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full flex justify-center py-3 px-4 sacco-btn-success text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            {{ __('Create Account') }}
        </button>

        <div class="text-center pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('member.login') }}" class="text-savings-600 hover:text-savings-700 font-medium">Sign in</a>
            </p>
        </div>
    </form>
</x-guest-layout>
