@extends('layouts.oficina')

@section('titulo', 'Serviços - AutoFix')

@section('conteudo')
    @include('partials.destaque')

    <div class="flex flex-wrap justify-between items-center mb-6 gap-3">
        <div>
            <h1 class="text-xl font-semibold text-white">Serviços</h1>
        </div>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('servicos.create') }}" class="px-3.5 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium rounded-xl text-xs transition">
                    + Criar Serviço
                </a>
            @endif
        @endauth
    </div>

    <!-- Barra de Filtros -->
    <div class="flex flex-wrap justify-between items-center gap-3 mb-7 bg-slate-900/70 p-3.5 rounded-2xl border border-slate-800/80">
        <form method="GET" action="{{ route('servicos.index') }}" class="flex items-center gap-2">
            <select name="categoria" onchange="this.form.submit()" class="rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3.5 py-2 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none">
                <option value="">Todas as categorias</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nome }}
                    </option>
                @endforeach
            </select>
            @if(request('categoria'))
                <a href="{{ route('servicos.index') }}" class="text-xs text-slate-400 hover:text-amber-400 px-2">Limpar</a>
            @endif
        </form>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ request()->fullUrlWithQuery(['direcao' => 'desc']) }}"
               class="px-3 py-1.5 rounded-lg border transition {{ request('direcao', 'desc') === 'desc' ? 'bg-amber-500 text-slate-950 font-semibold border-amber-500' : 'text-slate-400 border-slate-800 hover:text-white' }}">
                Recentes
            </a>
            <a href="{{ request()->fullUrlWithQuery(['direcao' => 'asc']) }}"
               class="px-3 py-1.5 rounded-lg border transition {{ request('direcao') === 'asc' ? 'bg-amber-500 text-slate-950 font-semibold border-amber-500' : 'text-slate-400 border-slate-800 hover:text-white' }}">
                Antigos
            </a>
        </div>
    </div>

    @if($servicos->isEmpty())
        <div class="bg-slate-900/70 p-10 rounded-2xl border border-slate-800/80 text-center text-slate-400 text-sm">
            <p class="mb-4">Sem serviços registados.</p>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('servicos.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium rounded-xl text-xs transition">
                        + Criar Serviço
                    </a>
                @endif
            @endauth
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($servicos as $servico)
                <div class="bg-slate-900/70 rounded-2xl border border-slate-800/80 overflow-hidden flex flex-col hover:border-slate-700 transition group">
                    <div class="h-44 overflow-hidden relative">
                        @include('partials.servico-imagem', ['servico' => $servico, 'class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-500'])
                        <span class="absolute top-3 left-3 px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-950/80 text-slate-200 backdrop-blur border border-slate-800/80">
                            {{ $servico->categoria->nome }}
                        </span>
                    </div>

                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h2 class="font-semibold text-white text-base leading-snug">{{ $servico->nome }}</h2>
                            <p class="text-xs text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">{{ $servico->descricao }}</p>
                        </div>

                        <div>
                            <div class="pt-4 mt-4 border-t border-slate-800/80 flex justify-between items-center">
                                <div>
                                    <span class="text-base font-bold text-amber-400">{{ number_format($servico->preco, 2, ',', ' ') }} €</span>
                                    <span class="text-xs text-slate-500 ml-1.5">{{ $servico->duracao_minutos }} min</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('servicos.show', $servico) }}" class="px-3 py-1.5 border border-slate-700 hover:border-slate-500 text-slate-300 text-xs font-medium rounded-lg transition">
                                        Detalhes
                                    </a>
                                    @if(!auth()->user()?->is_admin)
                                        <a href="{{ route('agendamentos.create', ['servico' => $servico->id]) }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-semibold rounded-lg transition">
                                            Agendar
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @auth
                                @if(auth()->user()->is_admin)
                                    <div class="mt-3 pt-3 border-t border-slate-800/60 flex justify-end gap-2">
                                        <a href="{{ route('servicos.edit', $servico) }}" class="px-2.5 py-1 text-amber-400 hover:text-amber-300 text-xs transition font-medium">
                                            Editar
                                        </a>
                                        <form action="{{ route('servicos.destroy', $servico) }}" method="POST" onsubmit="return confirm('Apagar este serviço?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 text-red-400 hover:text-red-300 text-xs transition font-medium cursor-pointer">
                                                Apagar
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $servicos->links() }}
        </div>
    @endif
@endsection
