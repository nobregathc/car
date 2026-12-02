@extends('layouts.oficina')

@section('titulo', 'AutoFix - Oficina Mecânica')

@section('conteudo')
    @include('partials.destaque')

    <!-- Secção Categorias -->
    <section class="mb-12">
        <div class="flex justify-between items-center mb-5">
            <div class="flex items-center gap-3">
                <h2 class="text-lg font-semibold text-white">Categorias</h2>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('categorias.create') }}" class="px-2.5 py-1 border border-slate-700 hover:border-slate-500 text-slate-300 font-medium rounded-lg text-xs transition">
                            + Criar Categoria
                        </a>
                    @endif
                @endauth
            </div>
            <a href="{{ route('categorias.index') }}" class="text-xs font-medium text-slate-400 hover:text-amber-400 transition">
                Ver todas &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($categorias as $categoria)
                <a href="{{ route('categorias.show', $categoria) }}" class="bg-slate-900/70 p-5 rounded-2xl border border-slate-800/80 hover:border-slate-700 transition block group">
                    <div class="flex justify-between items-start gap-2">
                        <h3 class="font-semibold text-slate-100 group-hover:text-amber-400 transition text-sm">{{ $categoria->nome }}</h3>
                        <span class="text-[11px] text-slate-500 shrink-0">
                            {{ $categoria->servicos_count }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">{{ $categoria->descricao }}</p>
                </a>
            @empty
                <div class="col-span-full bg-slate-900/70 p-8 rounded-2xl border border-slate-800/80 text-center text-slate-400 text-sm">
                    Nenhuma categoria registada.
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('categorias.create') }}" class="text-amber-400 font-medium hover:underline ml-1">Criar categoria</a>
                        @endif
                    @endauth
                </div>
            @endforelse
        </div>
    </section>

    <!-- Secção Serviços Recentes -->
    <section>
        <div class="flex justify-between items-center mb-5">
            <div class="flex items-center gap-3">
                <h2 class="text-lg font-semibold text-white">Serviços</h2>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('servicos.create') }}" class="px-2.5 py-1 border border-slate-700 hover:border-slate-500 text-slate-300 font-medium rounded-lg text-xs transition">
                            + Criar Serviço
                        </a>
                    @endif
                @endauth
            </div>
            <a href="{{ route('servicos.index') }}" class="text-xs font-medium text-slate-400 hover:text-amber-400 transition">
                Ver todos &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($servicosRecentes as $servico)
                <div class="bg-slate-900/70 rounded-2xl border border-slate-800/80 overflow-hidden flex flex-col hover:border-slate-700 transition group">
                    <div class="h-44 overflow-hidden relative">
                        @include('partials.servico-imagem', ['servico' => $servico, 'class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-500'])
                        <span class="absolute top-3 left-3 px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-950/80 text-slate-200 backdrop-blur border border-slate-800/80">
                            {{ $servico->categoria->nome }}
                        </span>
                    </div>

                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-white text-base leading-snug">{{ $servico->nome }}</h3>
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
            @empty
                <div class="col-span-full bg-slate-900/70 p-8 rounded-2xl border border-slate-800/80 text-center text-slate-400 text-sm">
                    Nenhum serviço registado.
                </div>
            @endforelse
        </div>
    </section>
@endsection
