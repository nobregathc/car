@extends('layouts.oficina')

@section('titulo', $servico->nome . ' - AutoFix')

@section('conteudo')
    <div class="mb-5">
        <a href="{{ route('servicos.index') }}" class="text-xs font-medium text-slate-400 hover:text-amber-400 transition">
            &larr; Voltar aos serviços
        </a>
    </div>

    <div class="bg-slate-900/70 rounded-2xl border border-slate-800/80 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Imagem -->
            <div class="h-64 md:h-full relative overflow-hidden bg-slate-950">
                @include('partials.servico-imagem', ['servico' => $servico, 'class' => 'w-full h-full object-cover'])
            </div>

            <!-- Informação do Serviço -->
            <div class="p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <a href="{{ route('categorias.show', $servico->categoria) }}" class="text-xs font-medium text-amber-400 hover:underline">
                            {{ $servico->categoria->nome }}
                        </a>
                        <span class="text-xs text-slate-500">{{ $servico->created_at?->format('d/m/Y') }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white mb-3 leading-tight">{{ $servico->nome }}</h1>
                    <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-line mb-6">{{ $servico->descricao }}</p>

                    <!-- Preço e Duração -->
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 mb-6">
                        <div>
                            <span class="block text-xs text-slate-400">Preço</span>
                            <span class="text-2xl font-bold text-amber-400">{{ number_format($servico->preco, 2, ',', ' ') }} €</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400">Duração estimada</span>
                            <span class="text-xl font-semibold text-white">{{ $servico->duracao_minutos }} min</span>
                        </div>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="pt-5 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-3">
                    @auth
                        @if(auth()->user()->is_admin)
                            <div class="flex gap-2">
                                <a href="{{ route('servicos.edit', $servico) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-xs rounded-xl transition">
                                    Editar
                                </a>
                                <form action="{{ route('servicos.destroy', $servico) }}" method="POST" onsubmit="return confirm('Eliminar este serviço definitivamente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 border border-red-500/40 hover:bg-red-500/10 text-red-400 font-semibold text-xs rounded-xl transition cursor-pointer">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('agendamentos.create', ['servico' => $servico->id]) }}" class="w-full sm:w-auto px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-sm rounded-xl transition text-center">
                                Agendar serviço
                            </a>
                        @endif
                    @else
                        <a href="{{ route('agendamentos.create', ['servico' => $servico->id]) }}" class="w-full sm:w-auto px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-sm rounded-xl transition text-center">
                            Agendar serviço
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
