<x-layout title="Dashboard">

    <x-spinner />

    {{-- Navbar --}}

    <x-navbar />


    {{-- Main Section --}}
    <section class="w-full p-10 flex flex-col md:flex-row gap-6 justify-center items-center md:items-start">
        <form action="{{ route('send.email') }}" method="POST" class="compose-email w-full md:w-6/12">
            @csrf

            {{-- Message textarea --}}
            <div class="mb-6">
                <textarea
                    id="email_message"
                    name="email_message"
                    class="p-2 border border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 rounded-md w-full h-40 outline-none transition duration-200"
                    placeholder="Write your email here..."
                >{{ old('email_message') }}</textarea>

                @error('email_message')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Recipient email --}}
            <div class="mb-6">
                <input
                    id="recipient_email"
                    name="recipient_email"
                    type="email"
                    value="{{ old('recipient_email') }}"
                    class="p-2 border border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 rounded-md w-full outline-none transition duration-200"
                    placeholder="Recipient Email"
                />

                @error('recipient_email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit button --}}
            {{-- Submit email Using Form Submition --}}
            <button
                type="submit"
                class="font-grotesk rounded-sm font-semibold p-3 px-4 w-full bg-purple-600 mb-6 text-white hover:bg-purple-700">
                Send Mail (FORM SUBMIT)
            </button>
            {{-- Submit the email using API --}}
            <button
                id="send_email_button"
                class="font-grotesk rounded-sm font-semibold p-3 px-4 w-full bg-gray-950 mb-6 text-white hover:bg-gray-900">
                Send Mail (API)
            </button>

            {{-- Success message --}}
            @if (session('success'))
                <div
                    x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 4000)"
                    x-show="show"
                    x-transition
                    class="text-green-600 font-semibold"
                >
                    {{ session('success') }}
                </div>
            @endif
        </form>

        {{-- Mial History and Actions--}}
        <div class="mail-history border-l-2 border-gray-500 h-full w-full md:w-6/12">

            <div class="mx-3 shadow rounded-md p-4 w-full lg:w-96">
                <h2 class="font-bold text-lg mb-4 text-gray-700">History</h2>

                <div class="history-container">
                    <div class="">
                        <div class="">

                        </div>
                    </div>
                </div>
        </div>
    </section>

</x-layout>
