<x-app-layout>
    <div class="bg-[#f8fafc] overflow-hidden flex items-center justify-center p-4">
        <div class="w-full max-w-[1440px] min-h-full grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="flex-[2.5] h-full bg-white border border-slate-200/60 rounded-[2.5rem] shadow-xl shadow-slate-200/50 flex flex-col overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-5 flex justify-between items-center shadow-md flex-shrink-0">
                    <div class="flex items-center gap-4 text-white">
                        <div class="p-2.5 bg-white/20 backdrop-blur-md rounded-xl shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold tracking-tight">Credenciales de Aplicación</h2>
                            <p class="text-[10px] font-medium text-indigo-100 uppercase tracking-[0.2em] mt-0.5">MhegasDev Engine • Configuración de APIs</p>
                        </div>
                    </div>
                    @if(auth()->user()->hasConnectedNetworks())
                        <a href="{{ route('dashboard') }}" class="group flex items-center gap-2 text-[10px] font-black text-white bg-white/10 px-5 py-2.5 rounded-2xl uppercase tracking-widest border border-white/20 backdrop-blur-sm hover:bg-white/20 transition-all">
                            <span>Ir al Dashboard</span>
                            <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endif
                </div>
                <div class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar space-y-6">
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-3xl text-xs font-bold flex items-center gap-3 animate-fade-in shadow-sm">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-3 mb-5">
                        <div class="flex items-center justify-between gap-4">
                            {{-- PASO 1 --}}
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    bg-green-600 text-white text-[11px] font-black">
                                    ✓
                                </span>
                                <div class="leading-tight">
                                    <p class="text-xs font-black text-green-700">
                                        Aplicaciones
                                    </p>
                                    <p class="text-[10px] text-slate-500">
                                        {{ $apps->count() }} registradas
                                    </p>
                                </div>
                            </div>
                            {{-- CONECTOR --}}
                            <div class="flex-1 h-[2px] bg-indigo-200 rounded-full"></div>
                            {{-- PASO 2 --}}
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    {{ $accounts->count()
                                        ? 'bg-green-600 text-white'
                                        : 'bg-slate-200 text-slate-500' }}
                                    text-[11px] font-black">
                                    {{ $accounts->count() ? '✓' : '2' }}
                                </span>
                                <div class="leading-tight">
                                    <p class="text-xs font-black
                                        {{ $accounts->count() ? 'text-green-700' : 'text-slate-400' }}">
                                        Cuentas
                                    </p>
                                    <p class="text-[10px] text-slate-500">
                                        {{ $accounts->count() }} autorizadas
                                    </p>
                                </div>
                            </div>
                            {{-- CONECTOR --}}
                            <div class="flex-1 h-[2px] bg-indigo-200 rounded-full"></div>

                            {{-- PASO 3 --}}
                            <div class="flex items-center gap-3 opacity-60">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    bg-slate-200 text-slate-500 text-[11px] font-black">
                                    3
                                </span>
                                <div class="leading-tight">
                                    <p class="text-xs font-black text-slate-400">
                                        Publicaciones
                                    </p>
                                    <p class="text-[10px] text-slate-400">
                                        Próximamente
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <section class="space-y-6">
                        <div class="flex items-center gap-4 ml-2">
                            <span class="w-8 h-[2px] bg-indigo-600 rounded-full"></span>
                            <h3 class="text-[11px] font-black text-slate-800 uppercase tracking-[0.3em]">Registrar Nueva Aplicación</h3>
                        </div>
                        <form method="POST" action="{{ route('integrations.apps.store') }}" class="space-y-6 bg-slate-50/50 p-8 lg:p-10 rounded-[3rem] border border-slate-100 shadow-inner">
                            @csrf
                            <div class="space-y-6 ">
                                <p class="text-xs font-black text-indigo-500 uppercase tracking-widest mb-2">
                                    Paso 1 · Plataforma
                                </p>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Proveedor de Red Social</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                        </div>
                                        <select id="networkSelect" name="network" onchange="handleNetworkChange()" class="w-full bg-slate-50 border-slate-100 text-slate-700 rounded-2xl py-3 pl-11 pr-10 text-xs font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                            @foreach($networks as $net)
                                                <option value="{{ $net->code }}">{{ $net->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs font-black text-indigo-500 uppercase tracking-widest mt-6 mb-2">
                                    Paso 2 · Credenciales OAuth
                                </p>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Client ID / App ID</label>
                                    <input name="client_id" required placeholder="Ingresa el ID proporcionado por el proveedor"
                                        class="w-full bg-white border-slate-200 text-slate-700 rounded-2xl py-4 px-6 text-sm font-bold focus:ring-8 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all shadow-sm placeholder-slate-300">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Client Secret</label>
                                    <input name="client_secret" type="password" required placeholder="••••••••••••••••••••••••••••••••"
                                        class="w-full bg-white border-slate-200 text-slate-700 rounded-2xl py-4 px-6 text-sm font-bold focus:ring-8 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all shadow-sm placeholder-slate-300">
                                </div>
                                <p class="text-xs font-black text-indigo-500 uppercase tracking-widest mt-6 mb-2">
                                    Paso 3 · Redirect URI
                                </p>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Redirect URI (Callback URL)</label>
                                    <input name="redirect_uri" required placeholder="https://tudominio.com/oauth/callback"
                                        class="w-full bg-white border-slate-200 text-slate-700 rounded-2xl py-4 px-6 text-[11px] font-bold focus:ring-8 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all shadow-sm placeholder-slate-300 font-mono">
                                    <p class="text-[10px] text-slate-400 mt-2">
                                        Debe coincidir exactamente con la URL registrada en el panel del proveedor.
                                    </p>
                                </div>
                                <div class="pt-4">
                                    <button class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-md transition-all duration-300 transform hover:-translate-y-0.5 uppercase tracking-wider">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                        Vincular Aplicación
                                    </button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
            {{-- ================== COLUMNA DERECHA ================== --}}
            <div class="bg-white border border-slate-200/60 rounded-[2.5rem] shadow-xl shadow-slate-200/50 flex flex-col overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-5 flex justify-between items-center shadow-md flex-shrink-0">
                    <div class="flex items-center gap-4 text-white">
                        <div class="p-2.5 bg-white/20 backdrop-blur-md rounded-xl shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold tracking-tight">Aplicaciónes Registradas</h2>
                            <p class="text-[10px] font-medium text-indigo-100 uppercase tracking-[0.2em] mt-0.5">MhegasDev Engine • Conexion de Aplicaciones</p>
                        </div>
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar space-y-6">
                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3 mb-5">
                        <div class="flex items-center gap-4 justify-between">
                            {{-- PASO 1 --}}
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    bg-indigo-600 text-white text-[11px] font-black">
                                    1
                                </span>
                                <p class="text-xs font-bold text-slate-700 leading-tight">
                                    Guardar<br>
                                    <span class="text-[10px] text-slate-400 font-medium">
                                        Credenciales
                                    </span>
                                </p>
                            </div>
                            {{-- CONECTOR --}}
                            <div class="flex-1 h-[2px] bg-slate-200 rounded-full"></div>
                            {{-- PASO 2 --}}
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    bg-indigo-100 text-indigo-600 text-[11px] font-black">
                                    2
                                </span>
                                <p class="text-xs font-bold text-slate-700 leading-tight">
                                    Autorizar<br>
                                    <span class="text-[10px] text-slate-400 font-medium">
                                        Red social
                                    </span>
                                </p>
                            </div>
                            {{-- CONECTOR --}}
                            <div class="flex-1 h-[2px] bg-slate-200 rounded-full"></div>
                            {{-- PASO 3 --}}
                            <div class="flex items-center gap-3 opacity-70">
                                <span class="w-7 h-7 flex items-center justify-center rounded-full
                                    bg-slate-200 text-slate-500 text-[11px] font-black">
                                    3
                                </span>
                                <p class="text-xs font-bold text-slate-500 leading-tight">
                                    Programar<br>
                                    <span class="text-[10px] text-slate-400 font-medium">
                                        Publicaciones 🚀
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4 mt-6">
                        @forelse($apps as $app)
                            @php
                                $isAuthorized = $accounts->where('provider', $app->provider)->count() > 0;
                            @endphp

                            <div class="group relative flex items-center justify-between
                                bg-white
                                border {{ $isAuthorized ? 'border-green-200' : 'border-indigo-200' }}
                                p-6 rounded-[2rem]
                                hover:shadow-lg hover:shadow-indigo-500/5
                                transition-all">

                                {{-- INDICADOR DE PASO --}}
                                <div class="absolute -top-3 left-6 text-[9px] font-black uppercase tracking-widest
                                    px-3 py-1 rounded-full
                                    {{ $isAuthorized
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-indigo-100 text-indigo-700' }}">
                                    Paso 2 · {{ $isAuthorized ? 'Autorizado' : 'Autorizar' }}
                                </div>

                                {{-- INFO APP --}}
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14
                                        {{ $isAuthorized ? 'bg-green-600 text-white' : 'bg-indigo-600 text-white' }}
                                        rounded-2xl flex items-center justify-center
                                        font-black shadow-sm">
                                        {{ substr($app->provider, 0, 1) }}
                                    </div>

                                    <div class="overflow-hidden">
                                        <p class="text-base font-black text-slate-800 tracking-tight">
                                            {{ ucfirst($app->provider) }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 font-mono truncate uppercase">
                                            {{ $app->client_id }}
                                        </p>

                                        <span class="inline-block mt-2 text-[9px] font-black uppercase tracking-widest
                                            px-2.5 py-1 rounded-full
                                            {{ $isAuthorized
                                                ? 'bg-green-50 text-green-600 border border-green-100'
                                                : 'bg-yellow-50 text-yellow-600 border border-yellow-100' }}">
                                            {{ $isAuthorized ? 'Cuenta autorizada' : 'Pendiente OAuth' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- ACCIONES --}}
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('integrations.test', $app) }}" method="POST">
                                        @csrf
                                        <button
                                            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest
                                            {{ $isAuthorized
                                                ? 'bg-green-600 text-white hover:bg-green-700'
                                                : 'bg-indigo-600 text-white hover:bg-indigo-700' }}
                                            transition-all active:scale-95">
                                            {{ $isAuthorized ? 'Verificar' : 'Autorizar' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('integrations.apps.destroy', $app) }}">
                                        @csrf @method('DELETE')
                                        <button
                                            class="p-3 bg-red-50 text-red-500 rounded-xl
                                            hover:bg-red-500 hover:text-white
                                            transition-all active:scale-90"
                                            title="Eliminar App">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                    a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6
                                                    m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                        @empty
                            <div class="text-center py-16 border-2 border-dashed border-slate-100 rounded-[2.5rem] bg-slate-50/30">
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">
                                    No se han detectado aplicaciones registradas
                                </p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
            <div class="lg:col-span-2 bg-white border border-slate-200/60 rounded-[3rem] shadow-xl overflow-hidden">
                <div class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar space-y-6">
                    <div class="bg-white border border-slate-200/60 rounded-[3rem] flex-1 flex flex-col overflow-hidden shadow-xl shadow-slate-200/50">
                        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
                                <h3 class="text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">Canales Autorizados</h3>
                            </div>
                        </div>
                        <div class="flex-1 overflow-y-auto p-6 lg:p-8 custom-scrollbar space-y-4">
                            @forelse($accounts as $acc)
                                <div class="p-6 bg-white border border-slate-100 rounded-[2.5rem] hover:border-indigo-100 hover:shadow-lg hover:shadow-indigo-500/5 transition-all group relative overflow-hidden">
                                    <div class="flex justify-between items-start relative z-10">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-slate-50 rounded-2xl shadow-inner flex items-center justify-center text-indigo-600 font-black border border-white">
                                                {{ substr($acc->provider, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-800 tracking-tight">{{ ucfirst($acc->provider) }}</p>
                                                <span class="text-[8px] font-black text-green-600 uppercase tracking-widest bg-green-50 px-2.5 py-1 rounded-full border border-green-100 mt-2 inline-block">Sincronizado</span>
                                            </div>
                                        </div>
                                        <form method="POST" action="{{ route('integrations.accounts.disconnect', $acc) }}">
                                            @csrf @method('DELETE')
                                            <button class="p-2 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all active:scale-90">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="mt-5 pt-5 border-t border-slate-50 flex items-center justify-between text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                        <span>Sesión hasta</span>
                                        <span class="text-slate-600">{{ optional($acc->expires_at)->format('d M, Y') ?? '∞' }}</span>
                                    </div>
                                    <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-indigo-50/50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center py-24 opacity-30 grayscale">
                                    <svg class="w-16 h-16 text-slate-300 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" stroke-width="1.5"></path></svg>
                                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-center leading-loose">Esperando<br>Conexiones OAuth</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="p-6 bg-slate-50 border-t border-slate-100">
                            <div class="bg-[#1e293b] rounded-[2.5rem] p-6 text-white shadow-2xl relative overflow-hidden group">
                                <div class="relative z-10">
                                    <h4 class="text-[9px] font-black uppercase tracking-[0.3em] mb-3 flex items-center gap-3">
                                        <span class="p-1.5 bg-indigo-500 rounded-lg shadow-[0_0_10px_rgba(99,102,241,0.5)]">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-width="2.5"></path></svg>
                                        </span>
                                        Security Console
                                    </h4>
                                    <p class="text-[11px] text-slate-400 font-medium leading-relaxed italic">
                                        "Asegúrate de que la Redirect URI configurada aquí sea idéntica a la registrada en el Panel de Desarrolladores del proveedor."
                                    </p>
                                </div>
                                <div class="absolute -right-8 -top-8 w-24 h-24 bg-indigo-500/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 20px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        select { background-image: none !important; }
        @keyframes fade-in { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fade-in 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    </style>
</x-app-layout>
