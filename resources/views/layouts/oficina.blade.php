<!DOCTYPE html>
<html lang="pt-PT" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>@yield('titulo', 'AutoFix - Oficina Mecânica')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 flex flex-col min-h-screen antialiased selection:bg-amber-500 selection:text-slate-900">

    <nav class="bg-slate-950/90 backdrop-blur border-b border-slate-800/80 text-white sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('inicio') }}" class="text-lg font-extrabold text-white tracking-tight flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                AutoFix
            </a>

            <!-- Links de Navegação -->
            <div class="flex flex-wrap items-center gap-1 text-sm">
                <a href="{{ route('inicio') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('inicio') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-white' }}">
                    Início
                </a>
                <a href="{{ route('servicos.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('servicos.*') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-white' }}">
                    Serviços
                </a>
                <a href="{{ route('categorias.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('categorias.*') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-white' }}">
                    Categorias
                </a>

                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.calendario') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.calendario') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-amber-400' }}">
                            Calendário
                        </a>
                    @else
                        <a href="{{ route('agendamentos.create') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('agendamentos.create') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-amber-400/90 hover:text-amber-300 font-medium' }}">
                            Agendar
                        </a>
                        <a href="{{ route('agendamentos.meus') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('agendamentos.meus') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-white' }}">
                            Marcações
                        </a>
                    @endif
                @else
                    <a href="{{ route('agendamentos.create') }}" class="px-3 py-1.5 rounded-lg transition text-amber-400/90 hover:text-amber-300 font-medium">
                        Agendar
                    </a>
                @endauth

                <a href="{{ route('contacto') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('contacto') ? 'text-amber-400 font-semibold bg-slate-900' : 'text-slate-400 hover:text-white' }}">
                    Contacto
                </a>
            </div>

            <!-- Área de Utilizador -->
            <div class="flex flex-wrap items-center gap-3 text-xs">
                @guest
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white transition">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-amber-500 text-slate-950 font-semibold hover:bg-amber-400 transition">
                        Criar conta
                    </a>
                @else
                    @if(auth()->user()->is_admin)
                        <div class="hidden sm:flex items-center gap-1.5">
                            <a href="{{ route('servicos.create') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 text-slate-200 font-medium transition">
                                + Serviço
                            </a>
                            <a href="{{ route('categorias.create') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 text-slate-200 font-medium transition">
                                + Categoria
                            </a>
                        </div>
                    @endif

                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-800">
                        <div class="text-right leading-tight">
                            <span class="block text-xs text-slate-300">{{ auth()->user()->email }}</span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider {{ auth()->user()->is_admin ? 'text-amber-400' : 'text-slate-500' }}">
                                {{ auth()->user()->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-slate-800 hover:border-red-500/40 text-slate-400 hover:text-red-400 text-xs font-medium transition cursor-pointer">
                                Sair
                            </button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    @if(session('sucesso'))
        <div class="max-w-6xl mx-auto w-full px-4 mt-6">
            <div class="bg-emerald-950/50 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-xl text-sm">
                {{ session('sucesso') }}
            </div>
        </div>
    @endif

    @if(session('erro'))
        <div class="max-w-6xl mx-auto w-full px-4 mt-6">
            <div class="bg-red-950/50 border border-red-500/30 text-red-300 px-4 py-3 rounded-xl text-sm">
                {{ session('erro') }}
            </div>
        </div>
    @endif

    <main class="flex-grow max-w-6xl mx-auto w-full px-4 py-8">
        @yield('conteudo')
    </main>

    <footer class="border-t border-slate-800/80 text-slate-500 text-xs py-6 mt-auto">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <span class="font-semibold text-slate-300">AutoFix</span>
                <a href="{{ route('servicos.index') }}" class="hover:text-slate-300 transition">Serviços</a>
                <a href="{{ route('categorias.index') }}" class="hover:text-slate-300 transition">Categorias</a>
                <a href="{{ route('contacto') }}" class="hover:text-slate-300 transition">Contacto</a>
            </div>
            <div>
                Feito por <span class="text-slate-300 font-medium">Dinis Nóbrega</span> • {{ date('Y') }}
            </div>
        </div>
    </footer>

</body>
</html>
