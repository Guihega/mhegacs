<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2">Inicia sesión para gestionar tus publicaciones</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden transition-all hover:shadow-indigo-100/50">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Acceso al Sistema
                        </h2>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold text-white tracking-wider uppercase">
                            Seguridad SSL
                        </span>
                    </div>
                </div>
                <x-auth-session-status class="m-6 mb-0" :status="session('status')" />
                <form method="POST" action="{{ route('login') }}" class="p-8 space-y-6">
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

                    <div class="space-y-2 group">
                        <div class="flex justify-between items-center ml-1">
                            <label for="password" class="text-xs font-bold text-indigo-900 uppercase tracking-widest">
                                Contraseña
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-indigo-600 hover:text-violet-700 transition-colors">
                                    ¿Olvidaste tu clave?
                                </a>
                            @endif
                        </div>
                        <div class="relative bg-gray-50 rounded-2xl ring-1 ring-gray-200 group-focus-within:ring-2 group-focus-within:ring-indigo-500 transition-all">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full bg-transparent border-none focus:ring-0 text-gray-800 py-3 px-4"
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                    </div>

                    <div class="flex items-center ml-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded-lg border-gray-200 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5 transition-all">
                            <span class="ms-3 text-sm font-medium text-gray-600">{{ __('Mantener sesión activa') }}</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button id="publishBtn" class="w-full py-4 rounded-2xl bg-indigo-600 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all transform active:scale-[0.98]">
                            Ingresar a mi Cuenta
                        </button>
                    </div>
                </form>

                <div class="bg-gray-50/50 p-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        ¿Aún no eres parte?
                        <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-violet-700 underline underline-offset-4">
                            Crea una cuenta ahora
                        </a>
                    </p>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-center gap-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Servidor Activo</span>
                </div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">© 2026 MhegasDev</div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('publishBtn').addEventListener('click', function() {
            this.innerHTML = `
                <span class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Verificando...
                </span>
            `;
        });
    </script>
</x-guest-layout>
