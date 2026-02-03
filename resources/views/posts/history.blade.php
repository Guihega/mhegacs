<x-app-layout>
<x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-800">
        Historial de publicaciones
    </h2>
</x-slot>

<div class="py-10 max-w-6xl mx-auto space-y-6">

@foreach($posts as $post)

<div class="bg-white rounded-2xl shadow border border-gray-100 p-6 flex flex-col md:flex-row justify-between gap-6">

    <div class="space-y-2 flex-1">
        <div class="flex items-center gap-3">
            <span class="text-sm font-bold text-indigo-600 uppercase">
                {{ ucfirst($post->network) }}
            </span>

            <span class="text-xs text-gray-400">
                {{ $post->published_at?->format('d M Y H:i') ?? 'Pendiente' }}
            </span>
        </div>

        <p class="text-gray-800 leading-relaxed">
            {{ $post->message }}
        </p>

        <p class="text-sm text-gray-500">
            Página: {{ $post->page->name }}
        </p>
    </div>

    <div class="flex items-center">

        @if($post->status === 'published')
            <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold text-sm">
                Publicado
            </span>
        @elseif($post->status === 'failed')
            <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 font-semibold text-sm">
                Fallido
            </span>
        @else
            <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-semibold text-sm">
                Pendiente
            </span>
        @endif

    </div>
</div>

@endforeach

<div class="pt-6">
    {{ $posts->links() }}
</div>

</div>
</x-app-layout>
