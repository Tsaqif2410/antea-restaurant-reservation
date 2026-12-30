
<x-guest-layout>

    <div class="mb-9">

        <p class="text-[10px] font-semibold tracking-[0.35em] uppercase text-[#B77B45] mb-4">
            Welcome Back
        </p>

        <h2 class="font-serif text-4xl text-[#30251F] leading-tight">
            Welcome <span class="italic text-[#B77B45]">Back.</span>
        </h2>

        <p class="text-sm text-[#8A7B70] mt-3 leading-6">
            Sign in to your account and continue your dining experience with ANTEA.
        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-5"
        :status="session('status')"
    />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email"
                   class="block text-xs font-semibold tracking-wider text-[#514237] mb-2">
                EMAIL ADDRESS
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email address"
                class="w-full border border-[#DED5CA] bg-white px-4 py-3.5 text-sm text-[#30251F] placeholder:text-[#B5A99D] focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45] focus:outline-none transition duration-200"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password"
                       class="block text-xs font-semibold tracking-wider text-[#514237]">
                    PASSWORD
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-[#A77B51] hover:text-[#30251F] transition">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="w-full border border-[#DED5CA] bg-white px-4 py-3.5 pr-16 text-sm text-[#30251F] placeholder:text-[#B5A99D] focus:border-[#B77B45] focus:ring-1 focus:ring-[#B77B45] focus:outline-none transition duration-200"
                >

                <button
                    type="button"
                    onclick="togglePassword('password', this)"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#A77B51] hover:text-[#30251F]">
                    Show
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="w-4 h-4 rounded-sm border-[#CFC2B5] text-[#30251F] focus:ring-[#B77B45]"
                >

                <span class="text-xs text-[#75675C]">
                    Remember me
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <button
            type="submit"
            class="w-full bg-[#30251F] hover:bg-[#49382D] text-white py-4 text-xs font-semibold tracking-[0.2em] uppercase transition duration-300 flex items-center justify-center gap-3">
            Sign In to ANTEA
            <span>→</span>
        </button>

    </form>

    <!-- Register Link -->
    <div class="mt-8 pt-6 border-t border-[#E8DFD5] text-center">
        <p class="text-sm text-[#8A7B70]">
            Don't have an account?

            <a href="{{ route('register') }}"
               class="font-semibold text-[#A66F3F] hover:text-[#30251F] transition">
                Create Account
            </a>
        </p>
    </div>

    <!-- Password Toggle -->
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Hide';
            } else {
                input.type = 'password';
                button.textContent = 'Show';
            }
        }
    </script>

</x-guest-layout>
