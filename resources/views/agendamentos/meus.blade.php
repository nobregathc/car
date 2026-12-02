@extends('layouts.oficina')

@section('titulo', 'Meus Agendamentos - AutoFix')

@section('conteudo')
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <h1 class="text-xl font-semibold text-white">As Minhas Marcações</h1>
            <a href="{{ route('agendamentos.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-xs rounded-xl transition">
                + Nova Marcação
            </a>
        </div>

        @if($agendamentos->isEmpty())
            <div class="bg-slate-900/70 p-10 rounded-2xl border border-slate-800/80 text-center">
                <p class="text-sm text-slate-400 mb-5">Ainda não tem marcações registadas.</p>
                <a href="{{ route('agendamentos.create') }}" class="inline-flex px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-xs rounded-xl transition">
                    Agendar serviço
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($agendamentos as $agendamento)
                    <div class="bg-slate-900 p-5 sm:p-6 rounded-2xl border border-slate-800 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-slate-700 transition">
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $agendamento->estado_badge_class }}">
                                    {{ $agendamento->estado_label }}
                                </span>
                                <span class="text-xs text-slate-400 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $agendamento->data_hora->format('d/m/Y') }} às {{ $agendamento->data_hora->format('H:i') }}h
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-white">
                                {{ $agendamento->servico->nome }}
                            </h3>

                            @if($agendamento->veiculo)
                                <p class="text-xs text-slate-300 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    Veículo: <strong class="text-amber-400 font-semibold">{{ $agendamento->veiculo }}</strong>
                                </p>
                            @endif

                            @if($agendamento->observacoes)
                                <p class="text-xs text-slate-400 italic">"{{ $agendamento->observacoes }}"</p>
                            @endif

                            @if($agendamento->notas_admin)
                                <div class="mt-2 p-2.5 bg-slate-950 rounded-xl border border-slate-800 text-xs text-slate-300">
                                    <strong class="text-amber-400 block mb-0.5">Nota da Oficina:</strong>
                                    {{ $agendamento->notas_admin }}
                                </div>
                            @endif
                        </div>

                        <div class="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-800">
                            <div>
                                <span class="text-xl font-black text-amber-400">{{ number_format($agendamento->servico->preco, 2, ',', ' ') }} €</span>
                                <span class="block text-[10px] text-slate-400">{{ $agendamento->servico->duracao_minutos }} min estimados</span>
                            </div>

                            @if($agendamento->estado === 'pendente')
                                <form action="{{ route('agendamentos.cancelar', $agendamento) }}" method="POST" onsubmit="return confirm('Deseja realmente cancelar esta marcação?');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/30 text-xs font-semibold transition cursor-pointer">
                                        Cancelar Marcação
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $agendamentos->links() }}
            </div>
        @endif
    </div>
@endsection
