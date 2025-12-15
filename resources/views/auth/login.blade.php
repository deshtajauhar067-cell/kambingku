<x-guest-layout>

    <div class="max-w-md mx-auto bg-white p-8 shadow-lg rounded-lg">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">
            Login Akun
        </h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" value="Email" />
                <x-text-input 
                    id="email" 
                    type="email" 
                    name="email"
                    class="mt-1 block w-full"
                    required 
                    autofocus 
                    autocomplete="email"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" value="Password" />
                <x-text-input 
                    id="password" 
                    type="password" 
                    name="password"
                    class="mt-1 block w-full"
                    required
                    autocomplete="current-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-4">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember"
                    class="rounded border-gray-300"
                />
                <label for="remember_me" class="ml-2 text-sm text-gray-600">
                    Ingat saya
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
                    Daftar akun
                </a>

                <x-primary-button>
                    Login
                </x-primary-button>
            </div>
        </form>

    </div>

</x-guest-layout>
