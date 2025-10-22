<x-layout>
    <x-navbar />
    <div class="main w-full h-screen flex justify-center items-center bg-gray-50">
        <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-center font-grotesk mb-6 font-bold text-2xl md:text-3xl tracking-wide">
                Create your account
            </h1>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="text-sm mb-1 text-gray-700 font-mono font-semibold">Full Name</label>
                    <input type="text" name="name" id="name" class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition duration-200" placeholder="Enter your full name" />
                </div>
                <div>
                    <label for="email" class="text-sm mb-1 text-gray-700 font-mono font-semibold">Email</label>
                    <input type="email" name="email" id="email" class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition duration-200" placeholder="Enter your email" />
                </div>
                <div>
                    <label for="password" class="text-sm mb-1 text-gray-700 font-mono font-semibold">Password</label>
                    <input type="password" name="password" id="password" class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition duration-200" placeholder="Enter your password" />
                </div>
                <div>
                    <label for="password_confirmation" class="text-sm mb-1 text-gray-700 font-mono font-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition duration-200" placeholder="Confirm your password" />
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="submit" class="w-1/2 bg-black text-white py-2 rounded-md hover:bg-gray-900 transition">Register (Form)</button>
                    <button type="button" class="w-1/2 bg-white border border-black text-black py-2 rounded-md hover:bg-gray-100 transition">Register (API)</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
