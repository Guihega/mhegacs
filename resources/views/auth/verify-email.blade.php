<x-guest-layout>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <div class="max-w-md w-full">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Mhegas<span class="text-indigo-600">Dev</span>
                </h1>
                <p class="text-sm text-gray-500 mt-2">Casi listo para empezar</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden transition-all hover:shadow-indigo-100/50">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Verifica tu cuenta
                        </h2>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-bold text-white tracking-wider uppercase">
                            Paso Final
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="mb-6 bg-indigo-50 border border-indigo-100 p-5 rounded-2xl">
                        <p class="text-sm text-indigo-900 leading-relaxed font-medium">
                            {{ __('¡Gracias por unirte! Antes de comenzar, ¿podrías verificar tu correo haciendo clic en el enlace que te acabamos de enviar? Si no lo recibiste, con gusto te enviaremos otro.') }}
                        </p>
                    </div>

                    @if (session('status') == 'verification-link-sent')
                        <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-100 p-4 rounded-xl text-green-700 text-sm font-bold animate-fade-in">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            {{ __('Se ha enviado un nuevo enlace de verificación a tu correo.') }}
                        </div>
                    @endif

                    <div class="flex flex-col gap-4">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button id="resendBtn" class="w-full py-4 rounded-2xl bg-indigo-600 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all transform active:scale-[0.98]">
                                {{ __('Reenviar Correo de Verificación') }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-center text-sm font-bold text-gray-400 hover:text-red-500 transition-colors py-2">
                                {{ __('Cerrar Sesión') }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-gray-50/50 p-6 border-t border-gray-100 flex items-center justify-center">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">MhegasDev Engine • Esperando Validación</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('resendBtn').addEventListener('click', function() {
            this.innerHTML = `
                <span class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Enviando enlace...
                </span>
            `;
        });
    </script>
</x-guest-layout>
