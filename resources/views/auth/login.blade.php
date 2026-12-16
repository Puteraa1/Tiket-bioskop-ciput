<x-guest-layout>
    <!-- Ticket Card (Boarding Pass Style) -->
    <div
        class="ticket-card bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-150 flex flex-col relative transition-all duration-300 hover:shadow-2xl">

        <!-- Ticket Header -->
        <div class="bg-cinema-dark p-6 text-white text-center relative flex flex-col items-center">
            <div
                class="absolute top-3 left-4 bg-cinema-red text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded tracking-widest">
                STAFF ONLY
            </div>
            <img src="{{ asset('assets/image/logo.png') }}" alt="Logo Ciput" class="h-10 w-10 object-contain rounded-full border border-gray-700/50 shadow-sm mt-2">
            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1.5">CIPUT COMMUNITY</div>
            <h4 class="font-black text-lg tracking-tight mt-0.5">
                Log In Gateway
            </h4>
        </div>

        <!-- Ticket Main Body -->
        <div class="p-6 space-y-5 bg-white">
            <!-- Session Status -->
            <x-auth-session-status
                class="mb-4 text-xs font-semibold text-cinema-red bg-red-50 p-4 rounded-xl border border-red-100"
                :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1">
                    <label for="email"
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Email
                        Resepsionis</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </span>
                        <input id="email"
                            class="block w-full pl-10 pr-4 py-3.5 bg-cinema-surface border border-gray-200 rounded-2xl text-cinema-dark text-sm font-semibold focus:outline-none focus:border-cinema-red focus:ring-2 focus:ring-cinema-red/20 transition-all duration-200"
                            type="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" placeholder="nama@cinema.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-cinema-red font-bold" />
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <label for="password"
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input id="password"
                            class="block w-full pl-10 pr-4 py-3.5 bg-cinema-surface border border-gray-200 rounded-2xl text-cinema-dark text-sm font-semibold focus:outline-none focus:border-cinema-red focus:ring-2 focus:ring-cinema-red/20 transition-all duration-200"
                            type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-cinema-red font-bold" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox"
                            class="w-4 h-4 rounded border-gray-300 text-cinema-red focus:ring-cinema-red focus:ring-offset-0 cursor-pointer"
                            name="remember">
                        <span
                            class="ms-2 text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-cinema-dark transition-colors">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-[11px] font-bold text-gray-400 hover:text-cinema-red transition-colors uppercase tracking-wider"
                            href="{{ route('password.request') }}">
                            {{ __('Lupa sandi?') }}
                        </a>
                    @endif
                </div>

                <!-- Dashed Tear-off line -->
                <div class="relative py-2 my-1">
                    <div class="absolute left-0 right-0 border-t-2 border-dashed border-gray-200"></div>
                    <!-- Side notches -->
                    <div
                        class="absolute -left-9 top-[-1px] w-6 h-6 rounded-full bg-cinema-surface border-r border-gray-150">
                    </div>
                    <div
                        class="absolute -right-9 top-[-1px] w-6 h-6 rounded-full bg-cinema-surface border-l border-gray-150">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-cinema-dark text-white font-extrabold text-xs uppercase tracking-widest py-4 rounded-2xl hover:bg-cinema-red transition-all duration-200 shadow-md flex justify-center items-center gap-2 group cursor-pointer">
                        <span>Masuk Sistem</span>
                        <svg class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer of Ticket -->
        <div
            class="bg-gray-50 border-t border-gray-100 px-6 py-4 text-center text-[10px] text-gray-400 font-bold uppercase tracking-wider">
            Cinema Guest Pass System
        </div>

    </div>
</x-guest-layout>
