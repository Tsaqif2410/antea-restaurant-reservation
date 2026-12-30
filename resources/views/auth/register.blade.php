
<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.35em] text-[#B77B45]">
            Join ANTEA
        </p>

        <h1 class="font-serif text-4xl text-[#30251F]">
            Create <span class="italic text-[#B77B45]">Account.</span>
        </h1>

        <p class="mt-3 text-sm leading-6 text-[#8B8179]">
            Create your account and start enjoying a memorable dining experience.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-[#51463E]">
                Full Name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                class="w-full border border-[#DED6CC] bg-white px-4 py-3 text-sm text-[#30251F] outline-none transition focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45]"
                placeholder="Enter your full name"
            >

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-[#51463E]">
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                class="w-full border border-[#DED6CC] bg-white px-4 py-3 text-sm text-[#30251F] outline-none transition focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45]"
                placeholder="name@example.com"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-[#51463E]">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                class="w-full border border-[#DED6CC] bg-white px-4 py-3 text-sm text-[#30251F] outline-none transition focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45]"
                placeholder="Create a password"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-[#51463E]">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="w-full border border-[#DED6CC] bg-white px-4 py-3 text-sm text-[#30251F] outline-none transition focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45]"
                placeholder="Confirm your password"
            >

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button
            type="submit"
            class="w-full bg-[#30251F] px-6 py-4 text-[11px] font-semibold uppercase tracking-[0.2em] text-white transition duration-300 hover:bg-[#B77B45]"
        >
            Create Account
            <span class="ml-2">→</span>
        </button>
    </form>

    <div class="mt-7 border-t border-[#E8E1D8] pt-6 text-center">
        <p class="text-xs text-[#8B8179]">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#B77B45] hover:text-[#30251F]">
                Sign In
            </a>
        </p>
    </div>


</x-guest-layout>
