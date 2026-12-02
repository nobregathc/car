@extends('layouts.oficina')

@section('titulo', 'Editar Serviço - AutoFix')

@section('conteudo')
    <div class="max-w-2xl mx-auto bg-slate-900 p-6 sm:p-8 rounded-2xl border border-slate-800 shadow-2xl">
        <div class="flex items-center gap-2 mb-6">
            <span class="w-2.5 h-6 bg-amber-500 rounded-full"></span>
            <h1 class="text-2xl font-bold text-white">Editar Serviço: <span class="text-amber-400">{{ $servico->nome }}</span></h1>
        </div>

        <form action="{{ route('servicos.update', $servico) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="categoria_servico_id" class="block text-sm font-medium text-slate-300 mb-1">Categoria *</label>
                <select name="categoria_servico_id" id="categoria_servico_id" class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ old('categoria_servico_id', $servico->categoria_servico_id) == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_servico_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nome" class="block text-sm font-medium text-slate-300 mb-1">Nome do Serviço *</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome', $servico->nome) }}" class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                @error('nome')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descricao" class="block text-sm font-medium text-slate-300 mb-1">Descrição *</label>
                <textarea name="descricao" id="descricao" rows="4" class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>{{ old('descricao', $servico->descricao) }}</textarea>
                @error('descricao')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="preco" class="block text-sm font-medium text-slate-300 mb-1">Preço (€) *</label>
                    <input type="number" step="0.01" min="0" name="preco" id="preco" value="{{ old('preco', $servico->preco) }}" class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                    @error('preco')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duracao_minutos" class="block text-sm font-medium text-slate-300 mb-1">Duração (minutos) *</label>
                    <input type="number" min="1" name="duracao_minutos" id="duracao_minutos" value="{{ old('duracao_minutos', $servico->duracao_minutos) }}" class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition" required>
                    @error('duracao_minutos')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-4 p-4 rounded-xl bg-slate-950/70 border border-slate-800">
                @if($servico->imagem_url)
                    <div class="flex flex-wrap items-center gap-4 pb-3 border-b border-slate-800">
                        <img src="{{ $servico->imagem_url }}" alt="{{ $servico->nome }}" class="w-24 h-16 object-cover rounded-lg border border-slate-700">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-slate-300">Imagem atual no Cloudinary</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $servico->imagem_url }}</p>
                            <label class="inline-flex items-center gap-2 mt-2 text-xs text-red-400 cursor-pointer">
                                <input type="checkbox" name="remover_imagem" value="1" class="rounded bg-slate-900 border-slate-700 text-red-500 focus:ring-red-500">
                                Remover fotografia atual
                            </label>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="imagem" class="block text-sm font-medium text-slate-300 mb-1">Substituir por novo ficheiro (enviado para o Cloudinary — máx. 5MB)</label>
                    <input type="file" name="imagem" id="imagem" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 cursor-pointer">
                    @error('imagem')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="imagem_url" class="block text-xs font-medium text-slate-400 mb-1">Ou colar URL direto do Cloudinary (opcional)</label>
                    <input type="url" name="imagem_url" id="imagem_url" value="{{ old('imagem_url', $servico->imagem_url) }}" placeholder="https://res.cloudinary.com/seu-cloud/image/upload/..." class="block w-full rounded-xl bg-slate-950 border border-slate-700 text-white px-4 py-2 text-xs focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition">
                    @error('imagem_url')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-5 border-t border-slate-800">
                <a href="{{ route('servicos.show', $servico) }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 rounded-xl text-sm font-semibold transition">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-xl text-sm shadow-lg shadow-amber-500/20 transition cursor-pointer flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Atualizar Serviço
                </button>
            </div>
        </form>
    </div>
@endsection
