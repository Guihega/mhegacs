<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18 py-1">

            {{-- LOGO --}}
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200 group-hover:bg-indigo-700 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="font-extrabold text-xl tracking-tight text-gray-900">
                            Mhegas<span class="text-indigo-600">Dev</span>
                        </span>
                    </a>
                </div>

                {{-- LINKS SOLO CUANDO HAY SESIÓN --}}
                @auth
                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-xs font-bold uppercase tracking-widest">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('posts.history')" :active="request()->routeIs('posts.*')" class="text-xs font-bold uppercase tracking-widest">
                        Publicaciones
                    </x-nav-link>

                    <x-nav-link :href="route('integrations.index')" :active="request()->routeIs('integrations.*')" class="text-xs font-bold uppercase tracking-widest">
                        Integraciones
                    </x-nav-link>
                </div>
                @endauth
            </div>

            {{-- LADO DERECHO --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                @auth
                {{-- ENGINE STATUS --}}
                <div class="hidden md:flex items-center gap-2 px-3 py-1 bg-green-50 rounded-full border border-green-100">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-[10px] font-bold text-green-700 uppercase tracking-tighter">
                        Engine Online
                    </span>
                </div>

                {{-- USER DROPDOWN --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-gray-200 text-sm font-bold rounded-xl text-gray-700 bg-gray-50 hover:text-indigo-600 hover:bg-white hover:border-indigo-200 transition">
                            <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 mr-2 text-[10px]">
                                {{ substr(Auth::user()->name,0,1) }}
                            </div>
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Mi Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-500">
                                Cerrar Sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @endauth
                {{-- BOTONES PARA VISITANTE --}}
                @guest
                    <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-700
                            border border-gray-200 bg-white
                            hover:text-indigo-600 hover:border-indigo-300 hover:bg-indigo-50
                            transition-all duration-200">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}"
                    class="px-5 py-2 rounded-xl text-sm font-bold text-white
                            bg-indigo-600 shadow-md shadow-indigo-200
                            hover:bg-indigo-700 hover:shadow-lg
                            transition-all duration-200">
                        Registrarse
                    </a>
                @endguest
            </div>

            {{-- MOBILE TOGGLE --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" class="sm:hidden border-t border-gray-100 bg-gray-50/50">

        @auth
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('posts.history')">Publicaciones</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('integrations.index')">Integraciones</x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 px-4">
            <div class="font-bold">{{ Auth::user()->name }}</div>
            <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();"
                    class="text-red-500">
                    Cerrar Sesión
                </x-responsive-nav-link>
            </form>
        </div>
        @endauth

        @guest
        <div class="p-4 space-y-2">
            <a href="{{ route('login') }}" class="block font-bold">Iniciar sesión</a>
            <a href="{{ route('register') }}" class="block font-bold text-indigo-600">Registrarse</a>
        </div>
        @endguest

    </div>
</nav>
