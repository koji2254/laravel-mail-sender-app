<x-layout>
    <x-navbar />
    <div class="main w-full h-screen flex justify-center items-center bg-gray-50 relative">

        {{-- Floating Popup (success or error) --}}
        @if (session('success') || $errors->any())
            <div id="popupMessage" class="absolute top-6 left-1/2 transform -translate-x-1/2
                {{ session('success') ? 'bg-black text-white' : 'bg-red-600 text-white' }}
                text-sm px-5 py-3 rounded-md shadow-lg transition-all duration-500">
                {{ session('success') ?? $errors->first('email') }}
            </div>
        @endif

        <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-center font-grotesk mb-6 font-bold text-2xl md:text-3xl tracking-wide">
                Forgot Password
            </h1>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="text-sm mb-1 text-gray-700 font-mono font-semibold">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="border border-gray-300 rounded-md p-2 w-full focus:border-black focus:ring focus:ring-gray-200 transition duration-200"
                        placeholder="Enter your email" />
                </div>

                <div class="flex justify-center mt-6">
                    <button
                        id="sendBtn"
                        type="submit"
                        class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-900 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Send Link
                    </button>
                </div>

                <div id="countdownWrapper" class="hidden text-center mt-4 text-gray-700 text-sm">
                    <span id="countdown" class="font-bold text-black">60</span>s before you can resend.
                </div>
            </form>
        </div>
    </div>

    <script>
        // Hide popup after 10s
        const popup = document.getElementById('popupMessage');
        if (popup) {
            setTimeout(() => {
                popup.style.opacity = '0';
                setTimeout(() => popup.remove(), 500);
            }, 10000);
        }

        const sendBtn = document.getElementById('sendBtn');
        const countdownWrapper = document.getElementById('countdownWrapper');
        const countdownEl = document.getElementById('countdown');

        @if (session('success'))
            // Disable button after successful send
            sendBtn.disabled = true;
            countdownWrapper.classList.remove('hidden');

            let timeLeft = 60;
            const timer = setInterval(() => {
                timeLeft--;
                countdownEl.textContent = timeLeft;

                if (timeLeft <= 0) {
                    clearInterval(timer);
                    sendBtn.disabled = false;
                    countdownWrapper.classList.add('hidden');
                    sendBtn.textContent = 'Resend Link';
                }
            }, 1000);
        @endif
    </script>
</x-layout>
