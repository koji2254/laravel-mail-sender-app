<x-layout>
    <x-navbar />
    <div class="main w-full h-screen flex justify-center items-center bg-gray-50">
        <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-center font-bold text-2xl mb-6">Reset Password</h1>

            @if (session('status'))
                <p class="text-green-600 text-center mb-4">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <ul class="text-red-600 text-sm mb-4 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf

                <!-- ✅ Hidden token field -->
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ $email ?? '' }}" readonly class="border border-gray-300 rounded-md p-2 w-full bg-gray-100 cursor-not-allowed focus:border-gray-300 focus:ring-0 transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-1">New Password</label>
                    <input type="password" id="password" name="password" required
                        class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition"
                        placeholder="Enter new password">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold mb-1">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition"
                        placeholder="Confirm new password">
                </div>

                <div class="mt-6">
                    <button type="submit"
                        class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-900 transition">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
