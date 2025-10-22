{{-- resources/views/components/navbar.blade.php --}}

<nav class="w-full h-16 border-b border-gray-200 bg-white shadow-sm">
    <div class="flex h-full max-w-7xl mx-auto px-6 justify-between items-center">
        {{-- Brand / Logo --}}
        <div class="text-xl md:text-2xl font-bold flex items-center gap-2">
            <h2>EMAIL PLATFORM</h2>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                     class="w-6 h-6 text-black">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
            </span>
        </div>

        {{-- Auth Buttons --}}
        <div class="flex items-center gap-2">
            @guest
                <a href="{{ route('register.form') }}">
                    <button
                        class="text-white bg-black rounded-sm font-semibold py-2 px-4 hover:bg-gray-800 transition">
                        Register
                    </button>
                </a>
                <a href="{{ route('login.form') }}">
                    <button
                        class="text-white bg-black rounded-sm font-semibold py-2 px-4 hover:bg-gray-800 transition">
                        Login
                    </button>
                </a>
            @else
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="font-semibold py-2 px-4 rounded-sm bg-red-600 text-white hover:bg-red-700 transition">
                        Logout
                    </button>
                </form>
            @endguest
        </div>
    </div>
</nav>
