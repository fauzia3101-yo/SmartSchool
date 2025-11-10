<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 via-blue-400 to-yellow-300 p-6">
        <div class="bg-white/80 backdrop-blur-lg shadow-2xl rounded-2xl w-full max-w-md p-8">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <img src="{{ asset('images/smartschool-logo.png') }}" alt="SmartSchool" class="w-30 h-30 mx-auto mb-3">
                <h1 class="text-3xl font-bold text-blue-700">Smart School</h1>
                <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-blue-700" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200" 
                                  type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-blue-700" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200" 
                                  type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-gray-700">{{ __('Ingat saya') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-blue-700 hover:text-blue-900" href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif

                    <x-primary-button class="ml-3 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-all">
                        {{ __('Log In') }}
                    </x-primary-button>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>
