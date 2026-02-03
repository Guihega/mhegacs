<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-bold text-2xl text-gray-900">
                Integraciones
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Conecta tus redes sociales para comenzar a publicar contenido
            </p>
        </div>
        @if(auth()->user()->hasConnectedNetworks())
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                      bg-indigo-600 text-white font-semibold shadow-md
                      hover:bg-indigo-700 hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                Ir al dashboard
            </a>
        @endif
    </div>
</x-slot>



<div class="max-w-5xl mx-auto mt-10 space-y-10">

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-xl">
        {{ $errors->first() }}
    </div>
@endif

{{-- ========================= --}}
{{-- 🔐 Apps por usuario --}}
{{-- ========================= --}}
<div class="bg-white p-6 rounded-2xl shadow">

<h3 class="font-bold mb-4">Credenciales de aplicaciones</h3>

<form method="POST" action="{{ route('integrations.apps.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
@csrf

<select name="provider" class="appearance-none w-full bg-gray-50 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-indigo-500 py-3 px-4 text-gray-700 transition-all cursor-pointer">
    @foreach($networks as $net)
    <option value="{{ $net->code }}">{{ $net->name }}</option>
    @endforeach
</select>

<input name="client_id" required placeholder="Client ID" class="border rounded-lg p-2">
<input name="client_secret" required placeholder="Client Secret" class="border rounded-lg p-2">
<input name="redirect_uri" required placeholder="Redirect URI" class="border rounded-lg p-2">

<button class="bg-indigo-600 text-white rounded-lg px-4 py-2">
    Guardar
</button>
</form>

{{-- LISTADO DE APPS --}}
<div class="mt-6 space-y-2 text-sm">

@forelse($apps as $app)
    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">

        <div>
            <p class="font-semibold">
                {{ ucfirst($app->provider) }}
            </p>
            <p class="text-gray-500 text-xs">
                {{ $app->client_id }}
            </p>
        </div>

        <div class="flex items-center gap-4">

            {{-- ✅ Probar conexión --}}
            <form action="{{ route('integrations.test', $app) }}" method="POST">
                @csrf
                <button class="text-indigo-600 hover:underline text-sm">
                    Probar conexión
                </button>
            </form>

            {{-- 🗑 Eliminar --}}
            <form method="POST" action="{{ route('integrations.apps.destroy', $app) }}">
                @csrf @method('DELETE')
                <button class="text-red-600 text-sm hover:underline">
                    Eliminar
                </button>
            </form>

        </div>
    </div>
@empty
    <p class="text-gray-400">No hay aplicaciones registradas</p>
@endforelse

</div>

</div>

{{-- ========================= --}}
{{-- 🔗 Cuentas OAuth conectadas --}}
{{-- ========================= --}}
<div class="bg-white p-6 rounded-2xl shadow">

<h3 class="font-bold mb-4">Cuentas conectadas</h3>

@forelse($accounts as $acc)
    <div class="flex justify-between items-center bg-gray-50 p-3 rounded mb-2">

        <div>
            <p class="font-semibold">
                {{ ucfirst($acc->provider) }}
            </p>
            <p class="text-xs text-gray-500">
                Token activo hasta {{ optional($acc->expires_at)->format('Y-m-d H:i') ?? 'sin expiración' }}
            </p>
        </div>

        <form method="POST" action="{{ route('integrations.accounts.disconnect', $acc) }}">
            @csrf @method('DELETE')
            <button class="text-red-600 text-sm hover:underline">
                Desconectar
            </button>
        </form>
    </div>
@empty
    <p class="text-gray-400">No hay cuentas conectadas</p>
@endforelse

</div>

</div>
</x-app-layout>
