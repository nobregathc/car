@extends('layouts.oficina')

@section('titulo', $categoria->nome . ' - AutoFix')

@section('conteudo')
    <div class="mb-5">
        <a href="{{ route('categorias.index') }}" class="text-xs font-medium text-slate-400 hover:text-amber-400 transition">
            &larr; Voltar às categorias
        </a>
    </div>

    <!-- Cabeçalho da Categoria -->
    <div class="bg-slate-900/70 p-6 rounded-2xl border border-slate-800/80 mb-8">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white mb-1.5">{{ $categoria->nome }}</h1>
                <p class="text-slate-400 text-sm max-w-3xl leading-relaxed">{{ $categoria->descricao }}</p>
            </div>

            @auth
                @if(auth()->user()->is_admin)
                    <div class="flex gap-2">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-semibold rounded-xl transition">
                            Editar
                        </a>
                        <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('Eliminar esta categoria irá eliminar todos os seus serviços. Confirmar?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 border border-red-500/40 hover:bg-red-500/10 text-red-400 text-xs font-semibold rounded-xl transition cursor-pointer">
                                Eliminar
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <!-- Lista de Serviços desta Categoria -->
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-base font-semibold text-white">
            Serviços ({{ $servicos->total() }})
        </h2>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('servicos.create') }}" class="px-3 py-1.5 border border-slate-700 hover:border-slate-500 text-slate-200 text-xs font-medium rounded-lg transition">
                    + Novo Serviço
                </a>
            @endif
        @endauth
    </div>

    @if($servicos->isEmpty())
        <div class="bg-slate-900/70 p-10 rounded-2xl border border-slate-800/80 text-center text-slate-400 text-sm mb-10">
            <p class="mb-4">Ainda não existem serviços nesta categoria.</p>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('servicos.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium rounded-lg text-xs transition">
                        + Criar Serviço
                    </a>
                @endif
            @endauth
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
            @foreach($servicos as $servico)
                <div class="bg-slate-900/70 rounded-2xl border border-slate-800/80 hover:border-slate-700 transition overflow-hidden flex flex-col">
                    <div class="h-44 overflow-hidden relative">
                        @include('partials.servico-imagem', ['servico' => $servico, 'class' => 'w-full h-full object-cover'])
                    </div>
                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-white text-base">{{ $servico->nome }}</h3>
                            <p class="text-xs text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">{{ $servico->descricao }}</p>
                        </div>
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
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $servicos->links() }}
        </div>
    @endif
@endsection
