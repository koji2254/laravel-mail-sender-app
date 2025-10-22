<x-layout>
    <x-navbar />
    <div class="main w-full h-screen flex justify-center items-center">
        <div class="w-full max-w-md bg-white shadow-md rounded-md p-6">
            <h1 class="text-center font-bold text-2xl mb-4">Login</h1>

            {{-- Flash message --}}
            @if (session('success'))
                <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <ul class="text-red-600 text-sm mb-4 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" id="email" name="email"
                        class="border border-gray-300 rounded-md p-2 w-full focus:border-purple-400 focus:ring focus:ring-purple-200 transition"
                        placeholder="Enter your email" required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-1">Password</label>
                    <input type="password" id="password" name="password"
                        class="border border-gray-300 rounded-md p-2 w-full focus:border-purple-400 focus:ring focus:ring-purple-200 transition"
                        placeholder="Enter your password" required>
                </div>

                <div class="flex justify-between items-center">
                    <button type="submit"
                        class="bg-black text-white py-2 px-4 rounded-sm hover:bg-gray-800 transition">
                        Login with Form
                    </button>

                    <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:text-black">
                        Forgot Password?
                    </a>
                </div>
            </form>

            <div class="mt-6 text-center">
                <button
                    class="bg-white border border-black text-black py-2 px-4 rounded-sm hover:bg-gray-100 transition">
                    Login with API
                </button>
            </div>
        </div>
    </div>
</x-layout>
