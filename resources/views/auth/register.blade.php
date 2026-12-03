<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-white">Criar Conta</h1>
        <p class="text-xs text-slate-400 mt-1">Registe-se para marcar serviços na AutoFix</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nome -->
        <div>
            <label for="name" class="block text-xs font-medium text-slate-300 mb-1">Nome</label>
            <input id="name" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-medium text-slate-300 mb-1">Email</label>
            <input id="email" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Palavra-passe -->
        <div>
            <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Palavra-passe</label>
            <input id="password" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirmar Palavra-passe -->
        <div>
            <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1">Confirmar Palavra-passe</label>
            <input id="password_confirmation" class="block w-full rounded-lg bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between pt-2">
            <a class="text-xs text-slate-400 hover:text-amber-400 transition" href="{{ route('login') }}">
                Já tem conta?
            </a>

            <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg text-sm transition cursor-pointer">
                Registar
            </button>
        </div>
    </form>
</x-guest-layout>
