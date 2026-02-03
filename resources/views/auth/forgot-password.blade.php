<x-guest-layout>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <div class="max-w-md w-full">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2">Recuperación de acceso al sistema</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden transition-all hover:shadow-indigo-100/50">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            Restablecer Clave
                        </h2>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold text-white tracking-wider uppercase">
                            Seguridad
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="mb-6 bg-indigo-50 border border-indigo-100 p-4 rounded-2xl">
                        <p class="text-sm text-indigo-900 leading-relaxed font-medium">
                            {{ __('¿Olvidaste tu contraseña? No hay problema. Ingresa tu correo y te enviaremos un enlace para que elijas una nueva.') }}
                        </p>
                    </div>

                    <x-auth-session-status class="mb-6 text-sm font-bold text-green-600 bg-green-50 p-3 rounded-xl border border-green-100 text-center" :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf

                        <div class="space-y-2 group">
                            <label for="email" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Correo Electrónico
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="email" type="email" name="email" :value="old('email')" required autofocus
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="tu@ejemplo.com">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                        </div>

                        <div class="pt-2 flex flex-col gap-4">
                            <button id="resetBtn" class="w-full py-4 rounded-2xl bg-indigo-600 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all transform active:scale-[0.98]">
                                Enviar Enlace de Recuperación
                            </button>

                            <a href="{{ route('login') }}" class="text-center text-sm font-bold text-gray-400 hover:text-indigo-600 transition-colors">
                                Regresar al inicio de sesión
                            </a>
                        </div>
                    </form>
                </div>

                <div class="bg-gray-50/50 p-6 border-t border-gray-100 flex items-center justify-center">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">MhegasDev Engine v2.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('resetBtn').addEventListener('click', function() {
            if (this.closest('form').checkValidity()) {
                this.innerHTML = `
                    <span class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Enviando...
                    </span>
                `;
            }
        });
    </script>
</x-guest-layout>
