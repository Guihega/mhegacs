<x-app-layout>
    <div class="h-[calc(100vh-65px)] bg-[#f8fafc] overflow-hidden flex items-center justify-center p-4">
        <div class="w-full max-w-[1200px] h-full flex flex-col bg-white border border-slate-200/60 rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden">

            <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-5 flex justify-between items-center shadow-md flex-shrink-0">
                <div class="flex items-center gap-4 text-white">
                    <div class="p-2.5 bg-white/20 backdrop-blur-md rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold tracking-tight">Bitácora de Despliegue</h2>
                        <p class="text-[10px] font-medium text-indigo-100 uppercase tracking-[0.2em] mt-0.5">Historial de publicaciones activas</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <span class="text-[9px] font-black text-white bg-white/10 px-4 py-2 rounded-xl uppercase tracking-widest border border-white/20">
                        Total: {{ $posts->total() }} registros
                    </span>
                </div>
            </div>

            <div class="bg-white border-b border-slate-100 p-4 flex flex-col sm:flex-row items-center justify-between gap-4 flex-shrink-0">
                <div class="flex items-center gap-2 overflow-x-auto pb-2 sm:pb-0 w-full sm:w-auto">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2 mr-2 whitespace-nowrap">Filtrar por:</span>

                    <a href="{{ route('posts.history') }}"
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ !request('network') ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100 border border-slate-100' }}">
                        Todas
                    </a>

                    <a href="{{ route('posts.history', ['network' => 'facebook']) }}"
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ request('network') == 'facebook' ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100 border border-slate-100' }}">
                        Facebook
                    </a>

                    <a href="{{ route('posts.history', ['network' => 'instagram']) }}"
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ request('network') == 'instagram' ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100 border border-slate-100' }}">
                        Instagram
                    </a>

                    <a href="{{ route('posts.history', ['network' => 'tiktok']) }}"
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ request('network') == 'tiktok' ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-400 hover:bg-slate-100 border border-slate-100' }}">
                        TikTok
                    </a>
                </div>

                <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-tighter italic">Mostrando:</span>
                    <span class="text-[10px] font-bold text-indigo-600">{{ $posts->count() }} de {{ $posts->total() }}</span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6 lg:p-10 custom-scrollbar space-y-4 bg-slate-50/30">
                @forelse($posts as $post)
                    <div class="group bg-white border border-slate-100 p-6 rounded-[2.5rem] hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300 animate-fade-in">
                        <div class="flex flex-col md:flex-row justify-between gap-6">

                            <div class="space-y-4 flex-1">
                                <div class="flex items-center gap-4">
                                    <div class="px-3.5 py-1.5 bg-indigo-50 rounded-xl border border-indigo-100 flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></div>
                                        <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">
                                            {{ $post->network }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span class="text-[10px] font-bold uppercase tracking-tighter italic">
                                            {{ $post->published_at?->format('d M, Y • H:i') ?? 'En cola de espera...' }}
                                        </span>
                                    </div>
                                </div>

                                <p class="text-slate-700 text-sm leading-relaxed font-medium">
                                    {{ $post->message }}
                                </p>

                                <div class="flex items-center gap-2 pt-2">
                                    <div class="w-1 h-1 bg-slate-300 rounded-full"></div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.1em]">
                                        Canal de despliegue: <span class="text-slate-600">{{ $post->page->name }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end md:w-36">
                                @if($post->status === 'published')
                                    <div class="flex items-center gap-2.5 px-5 py-2.5 bg-green-50 border border-green-100 rounded-2xl shadow-sm">
                                        <span class="w-2 h-2 bg-green-500 rounded-full shadow-[0_0_8px_rgba(34,197,94,0.6)]"></span>
                                        <span class="text-[10px] font-black text-green-700 uppercase tracking-widest">Éxito</span>
                                    </div>
                                @elseif($post->status === 'failed')
                                    <div class="flex items-center gap-2.5 px-5 py-2.5 bg-red-50 border border-red-100 rounded-2xl shadow-sm">
                                        <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(239,68,68,0.6)]"></span>
                                        <span class="text-[10px] font-black text-red-700 uppercase tracking-widest">Error</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2.5 px-5 py-2.5 bg-amber-50 border border-amber-100 rounded-2xl shadow-sm">
                                        <span class="w-2 h-2 bg-amber-500 rounded-full shadow-[0_0_8px_rgba(245,158,11,0.6)]"></span>
                                        <span class="text-[10px] font-black text-amber-700 uppercase tracking-widest">Espera</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-24 opacity-30 grayscale">
                        <svg class="w-16 h-16 text-slate-300 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 00-2-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="1.5"></path>
                        </svg>
                        <p class="text-[11px] font-black uppercase tracking-[0.4em] text-center leading-loose">No hay publicaciones<br>para este filtro</p>
                    </div>
                @endforelse
            </div>

            <div class="p-6 bg-white border-t border-slate-100 flex-shrink-0">
                {{ $posts->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 20px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fade-in 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    </style>
</x-app-layout>
