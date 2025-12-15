<x-guest-layout>

    <div class="max-w-md mx-auto bg-white p-8 shadow-lg rounded-lg">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">
            Daftar Akun Baru
        </h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <x-input-label for="name" value="Nama" />
                <x-text-input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="mt-1 block w-full" 
                    required 
                    autocomplete="name"
                />
            </div>

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" value="Email" />
                <x-text-input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="mt-1 block w-full" 
                    required 
                    autocomplete="email"
                />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" value="Password" />
                <x-text-input 
                    id="password" 
                    name="password" 
                    type="password"
                    class="mt-1 block w-full" 
                    required 
                    autocomplete="new-password"
                />
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                <x-text-input 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    type="password"
                    class="mt-1 block w-full" 
                    required 
                    autocomplete="new-password"
                />
            </div>

            <!-- Role Select -->
            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700">
                    Daftar Sebagai
                </label>
                <select 
                    id="role" 
                    name="role" 
                    required
                    class="mt-1 block w-full border rounded p-2"
                >
                    <option value="buyer">Buyer</option>
                    <option value="seller">Seller</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                    Sudah punya akun?
                </a>

                <x-primary-button>
                    Daftar
                </x-primary-button>
            </div>

        </form>

    </div>

</x-guest-layout>
