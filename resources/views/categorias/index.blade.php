@extends('layouts.oficina')

@section('titulo', 'Categorias - AutoFix')

@section('conteudo')
    @include('partials.destaque')

    <div class="flex flex-wrap justify-between items-center mb-6 gap-3">
        <div>
            <h1 class="text-xl font-semibold text-white">Categorias</h1>
        </div>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('categorias.create') }}" class="px-3.5 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium rounded-xl text-xs transition">
                    + Criar Categoria
                </a>
            @endif
        @endauth
    </div>

    @if($categorias->isEmpty())
        <div class="bg-slate-900/70 p-10 rounded-2xl border border-slate-800/80 text-center text-slate-400 text-sm">
            <p class="mb-4">Ainda não existem categorias registadas.</p>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('categorias.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium rounded-xl text-xs transition">
                        + Criar Categoria
                    </a>
                @endif
            @endauth
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($categorias as $categoria)
                <div class="bg-slate-900/70 p-5 rounded-2xl border border-slate-800/80 hover:border-slate-700 transition flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-2 mb-2">
                            <h2 class="text-base font-semibold text-white">{{ $categoria->nome }}</h2>
                            <span class="text-[11px] text-slate-400 shrink-0">
                                {{ $categoria->servicos_count }} {{ Str::plural('serviço', $categoria->servicos_count) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mb-5 leading-relaxed">{{ $categoria->descricao }}</p>
                    </div>

                    <div>
                        <a href="{{ route('categorias.show', $categoria) }}" class="block text-center w-full py-2 border border-slate-700 hover:border-slate-500 text-slate-300 text-xs font-medium rounded-xl transition">
                            Ver serviços &rarr;
                        </a>

                        @auth
                            @if(auth()->user()->is_admin)
                                <div class="mt-3 pt-3 border-t border-slate-800/60 flex justify-end gap-2">
                                    <a href="{{ route('categorias.edit', $categoria) }}" class="px-2.5 py-1 text-amber-400 hover:text-amber-300 text-xs transition font-medium">
                                        Editar
                                    </a>
                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('Apagar categoria e os seus serviços?');">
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
            @endforeach
        </div>

        <div class="mt-8">
            {{ $categorias->links() }}
        </div>
    @endif
@endsection
