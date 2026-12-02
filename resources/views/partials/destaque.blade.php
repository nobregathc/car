@if(isset($servicoDestaque) && $servicoDestaque)
    <div class="bg-slate-900/70 rounded-2xl overflow-hidden mb-10 border border-slate-800/80 grid grid-cols-1 md:grid-cols-3">
        <div class="h-52 md:h-auto relative overflow-hidden">
            @include('partials.servico-imagem', ['servico' => $servicoDestaque, 'class' => 'w-full h-full object-cover'])
        </div>
        <div class="p-6 md:p-7 md:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium text-amber-400">
                    <span class="px-2 py-0.5 rounded-md bg-amber-500/10 border border-amber-500/20">
                        Serviço em Destaque
                    </span>
                    @if(!empty($ehMaisPopular))
                        <span class="text-slate-400">• Mais procurado</span>
                    @endif
                    @if($servicoDestaque->categoria)
                        <span class="text-slate-500">• {{ $servicoDestaque->categoria->nome }}</span>
                    @endif
                </div>
                <h2 class="text-xl sm:text-2xl font-bold mt-3 text-white">{{ $servicoDestaque->nome }}</h2>
                <p class="text-slate-400 text-sm mt-2 line-clamp-2 leading-relaxed">{{ $servicoDestaque->descricao }}</p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 mt-6 pt-4 border-t border-slate-800/80">
                <div class="text-sm">
                    <span class="text-2xl font-bold text-amber-400">{{ number_format($servicoDestaque->preco, 2, ',', ' ') }} €</span>
                    <span class="text-slate-500 text-xs ml-2">{{ $servicoDestaque->duracao_minutos }} min</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('servicos.show', $servicoDestaque) }}"
                       class="px-4 py-2 border border-slate-700 hover:border-slate-500 text-slate-200 font-medium text-xs rounded-xl transition">
                        Ver detalhes
                    </a>
                    @if(!auth()->user()?->is_admin)
                        <a href="{{ route('agendamentos.create', ['servico' => $servicoDestaque->id]) }}"
                           class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-xs rounded-xl transition">
                            Agendar
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
