<x-guest-layout>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <div class="max-w-md w-full">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2">Verificación de identidad requerida</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden transition-all hover:shadow-indigo-100/50">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-.382-3.016z" />
                            </svg>
                            Área Protegida
                        </h2>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold text-white tracking-wider uppercase">
                            Acceso Seguro
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="mb-6 bg-amber-50 border border-amber-100 p-4 rounded-2xl flex gap-3">
                        <div class="text-amber-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <p class="text-sm text-amber-900 leading-relaxed font-medium">
                            {{ __('Esta es una zona segura. Por favor, confirma tu contraseña antes de continuar.') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
                        @csrf

                        <div class="space-y-2 group">
                            <label for="password" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Tu Contraseña
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                        </div>

                        <div class="pt-2">
                            <button id="confirmBtn" class="w-full py-4 rounded-2xl bg-indigo-600 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all transform active:scale-[0.98]">
                                {{ __('Confirmar Acceso') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-gray-50/50 p-6 border-t border-gray-100 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Sesión Protegida por MhegasDev</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('confirmBtn').addEventListener('click', function() {
            if (this.closest('form').checkValidity()) {
                this.innerHTML = `
                    <span class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Verificando...
                    </span>
                `;
            }
        });
    </script>
</x-guest-layout>
