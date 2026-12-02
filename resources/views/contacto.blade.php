@extends('layouts.oficina')

@section('titulo', 'Contacto - AutoFix')

@section('conteudo')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white">Contacto</h1>
            <p class="text-slate-400 text-xs mt-1">Pedidos de orçamento ou dúvidas sobre marcações</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Informações -->
            <div class="bg-slate-900/70 p-6 rounded-2xl border border-slate-800/80 flex flex-col justify-between gap-6">
                <div class="space-y-4 text-xs text-slate-300">
                    <div>
                        <strong class="block text-slate-400 font-medium mb-0.5">Morada</strong>
                        Rua da Mecânica, nº 123<br>4000-001 Porto
                    </div>

                    <div>
                        <strong class="block text-slate-400 font-medium mb-0.5">Telefone</strong>
                        +351 220 000 000
                    </div>

                    <div>
                        <strong class="block text-slate-400 font-medium mb-0.5">Email</strong>
                        geral@oficina.pt
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800/80 text-xs text-slate-400">
                    <strong class="text-slate-300 font-medium block mb-1">Horário</strong>
                    Seg a Sex: 08:30 – 18:30<br>Sábado: 09:00 – 13:00
                </div>
            </div>

            <!-- Formulário -->
            <div class="md:col-span-2 bg-slate-900/70 p-6 rounded-2xl border border-slate-800/80">
                <form action="{{ route('contacto.enviar') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nome" class="block text-xs font-medium text-slate-300 mb-1">Nome *</label>
                            <input type="text" name="nome" id="nome" value="{{ old('nome', auth()->user()->name ?? '') }}" class="block w-full rounded-xl bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                            @error('nome')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-slate-300 mb-1">Email *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="block w-full rounded-xl bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                            @error('email')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="assunto" class="block text-xs font-medium text-slate-300 mb-1">Assunto *</label>
                        <input type="text" name="assunto" id="assunto" value="{{ old('assunto') }}" placeholder="Ex: Pedido de orçamento para revisão" class="block w-full rounded-xl bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                        @error('assunto')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mensagem" class="block text-xs font-medium text-slate-300 mb-1">Mensagem *</label>
                        <textarea name="mensagem" id="mensagem" rows="4" placeholder="Escreva aqui a sua questão..." class="block w-full rounded-xl bg-slate-950 border border-slate-800 text-white px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>{{ old('mensagem') }}</textarea>
                        @error('mensagem')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold rounded-xl text-xs transition cursor-pointer">
                            Enviar mensagem
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
