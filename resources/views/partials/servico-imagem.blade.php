@if($servico->imagem_url)
    <img src="{{ $servico->imagem_url }}"
         alt="{{ $servico->nome }}"
         class="{{ $class ?? 'w-full h-full object-cover' }}">
@else
    <div class="w-full h-full bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 flex flex-col items-center justify-center text-slate-500 p-4 select-none">
        <svg class="w-10 h-10 text-amber-500/40 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-[11px] font-semibold tracking-wide text-slate-500">Sem fotografia</span>
    </div>
@endif
