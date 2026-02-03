<x-guest-layout>
    <div class="flex items-center justify-center p-4">
        <div class="max-w-2xl w-full"> <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2">Únete a la plataforma de gestión de contenido</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden transition-all hover:shadow-indigo-100/50">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            Crear Nueva Cuenta
                        </h2>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold text-white tracking-wider uppercase">
                            MhegasDev Engine
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" class="p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-6">
                        <div class="space-y-2 group">
                            <label for="name" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Nombre Completo
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="Ej. Juan Pérez">
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs" />
                        </div>

                        <div class="space-y-2 group">
                            <label for="email" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Correo Electrónico
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="tu@ejemplo.com">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                        </div>

                        <div class="space-y-2 group">
                            <label for="password" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Contraseña
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                        </div>

                        <div class="space-y-2 group">
                            <label for="password_confirmation" class="text-xs font-bold text-indigo-900 uppercase tracking-widest ml-1">
                                Confirmar Contraseña
                            </label>
                            <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                    placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-500 hover:text-indigo-600 transition-colors underline underline-offset-4">
                            ¿Ya tienes cuenta? Inicia sesión
                        </a>

                        <button id="registerBtn" class="w-full sm:w-auto px-10 py-4 rounded-2xl bg-indigo-600 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all transform active:scale-[0.98]">
                            Registrarme Ahora
                        </button>
                    </div>
                </form>

                <div class="bg-gray-50/50 p-6 border-t border-gray-100 flex items-center justify-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Sistemas Listos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('registerBtn').addEventListener('click', function() {
            // Solo cambia el texto si el formulario es válido (HTML5 validation)
            if (this.closest('form').checkValidity()) {
                this.innerHTML = `
                    <span class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Procesando...
                    </span>
                `;
            }
        });
    </script>
</x-guest-layout>
