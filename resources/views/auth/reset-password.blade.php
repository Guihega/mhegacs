<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
        <div class="max-w-2xl w-full">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2 font-medium">Finaliza la recuperación de tu cuenta</p>
            </div>
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200/60 overflow-hidden transition-all">
                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6 shadow-lg">
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white/20 backdrop-blur-md rounded-xl">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-.382-3.016z" />
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold tracking-tight">Nueva Credencial</h2>
                        </div>
                        <span class="px-3 py-1 bg-white/10 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/20">
                            MhegasDev Engine
                        </span>
                    </div>
                </div>
                <form method="POST" action="{{ route('password.store') }}" class="p-8 lg:p-10 space-y-8">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="space-y-2 group">
                        <label for="email" class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">
                            Confirmar Correo Electrónico
                        </label>
                        <div class="relative bg-slate-50 rounded-2xl border border-slate-100 ring-0 focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:border-indigo-500 transition-all">
                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-indigo-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                                class="w-full bg-transparent border-none focus:ring-0 text-slate-500 py-4 pl-12 pr-4 font-bold text-sm cursor-not-allowed">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="password" class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">
                                Nueva Contraseña
                            </label>
                            <div class="relative bg-white border border-slate-200 rounded-2xl focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:border-indigo-500 transition-all">
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="w-full bg-transparent border-none focus:ring-0 text-slate-700 py-4 px-5 font-medium"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                        </div>
                        <div class="space-y-2">
                            <label for="password_confirmation" class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">
                                Repetir Contraseña
                            </label>
                            <div class="relative bg-white border border-slate-200 rounded-2xl focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:border-indigo-500 transition-all">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full bg-transparent border-none focus:ring-0 text-slate-700 py-4 px-5 font-medium"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
                        </div>
                    </div>
                    <div class="pt-4">
                        <button id="resetBtn" class="w-full py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-xs font-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-0.5 transition-all active:scale-95">
                            {{ __('Restablecer Contraseña') }}
                        </button>
                    </div>
                </form>
                <div class="bg-slate-50/80 p-6 border-t border-slate-100 flex items-center justify-center">
                    <div class="flex items-center gap-2 text-slate-400">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold uppercase tracking-tighter">Motor de Seguridad Activo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('resetBtn').addEventListener('click', function(e) {
            const form = document.querySelector('form');
            if (form.checkValidity()) {
                this.innerHTML = `
                    <span class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        PROCESANDO...
                    </span>
                `;
            }
        });
    </script>
</x-guest-layout>
