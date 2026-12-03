<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-white">Iniciar Sessão</h1>
        <p class="text-xs text-slate-400 mt-1">Inicie sessão para agendar e acompanhar as suas marcações</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-medium text-slate-300 mb-1">Email</label>
            <input id="email" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Palavra-passe</label>
            <input id="password" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-950 text-amber-500 shadow-sm focus:ring-amber-500" name="remember">
                <span class="ms-2 text-xs text-slate-400">Lembrar-me</span>
            </label>
        </div>

        <div class="flex items-center justify-between pt-2">
            @if (Route::has('register'))
                <a class="text-xs text-slate-400 hover:text-amber-400 transition" href="{{ route('register') }}">
                    Criar nova conta
                </a>
            @else
                <span></span>
            @endif

            <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg text-sm shadow-md transition cursor-pointer">
                Entrar
            </button>
        </div>
    </form>
</x-guest-layout>
