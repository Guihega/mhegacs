<x-app-layout>
    <div class="h-[calc(100vh-65px)] bg-[#f8fafc] overflow-hidden flex items-center justify-center p-4">
        <div class="w-full max-w-[1400px] h-full flex flex-col lg:flex-row gap-6">

            <div class="flex-1 h-full bg-white border border-slate-200/60 rounded-[2.5rem] shadow-xl shadow-slate-200/50 flex flex-col overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-5 flex justify-between items-center shadow-md flex-shrink-0">
                    <div class="flex items-center gap-3 text-white">
                        <div class="p-2 bg-white/20 backdrop-blur-md rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold tracking-tight">Nueva Publicación</h2>
                    </div>
                    <span class="text-[9px] font-black text-white bg-white/10 px-3 py-1 rounded-full uppercase tracking-tighter border border-white/20">MhegasDev Engine</span>
                </div>

                <form id="publishForm" method="POST" action="{{ route('posts.publish') }}" class="flex-1 overflow-y-auto p-6 lg:p-8 space-y-6 custom-scrollbar" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Canal de Difusión</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                </div>
                                <select id="networkSelect" name="network" onchange="handleNetworkChange()"
                                    class="w-full bg-slate-50 border-slate-100 text-slate-700 rounded-2xl py-3 pl-11 pr-10 text-xs font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    @foreach($networks as $net)
                                        <option value="{{ $net->code }}">{{ $net->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Página Destino</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <select name="page_id" required class="w-full bg-slate-50 border-slate-100 text-slate-700 rounded-2xl py-3 pl-11 pr-10 text-xs font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                                    @foreach($pages as $page) <option value="{{ $page->id }}">{{ $page->name }}</option> @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Copywriting</label>
                        <div class="relative bg-white border border-slate-100 rounded-[2rem] focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:border-indigo-500 p-5 transition-all shadow-sm">
                            <textarea name="message" id="messageInputArea" rows="4" required class="w-full bg-transparent border-none focus:ring-0 text-slate-700 text-[15px] placeholder-slate-300 resize-none font-medium leading-relaxed" placeholder="Escribe el siguiente post viral..."></textarea>
                            <div class="flex justify-between items-center mt-3 pt-3 border-t border-slate-50">
                                <div class="flex gap-2">
                                    <button type="button" class="p-2 text-slate-400 hover:text-indigo-500 transition-colors">🙂</button>
                                    <button type="button" class="p-2 text-slate-400 hover:text-indigo-500 transition-colors">#️⃣</button>
                                </div>
                                <span id="charCounter" class="text-[9px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-2 py-1 rounded-md">0 / 2000</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Multimedia</label>
                        <div id="mediaDropzone" class="border-2 border-dashed border-slate-200 rounded-[2.5rem] p-6 hover:border-indigo-400 hover:bg-indigo-50/20 transition-all cursor-pointer min-h-[180px] flex flex-col items-center justify-center relative">

                            <div id="dropHint" class="text-center pointer-events-none">
                                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mx-auto mb-2 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </div>
                                <p class="text-xs font-bold text-slate-600 uppercase tracking-widest">Añadir Archivos</p>
                                <p class="text-[9px] font-medium text-slate-400 mt-1 uppercase">Múltiples Imágenes o Video (Max 50MB)</p>
                            </div>

                            <div id="dropContent" class="grid grid-cols-4 sm:grid-cols-6 gap-3 w-full mt-2"></div>

                            <input type="file" id="mediaInput" name="media[]" multiple accept="image/*,video/*" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                </form>

                <div class="p-5 bg-slate-50/80 border-t border-slate-100 flex justify-between items-center flex-shrink-0">
                    <div class="flex items-center gap-3 px-4 py-2 bg-white rounded-full border border-slate-100 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative h-2 w-2 rounded-full bg-green-500"></span>
                        </span>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Engine Online</span>
                    </div>
                    <div class="flex gap-4">
                        <input type="hidden" name="scheduled_at" id="scheduled_at">
                        <button type="button" onclick="schedulePost()" class="px-6 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 text-[10px] font-black uppercase tracking-widest hover:bg-slate-50 transition-all">Agendar</button>
                        <button id="publishBtn" form="publishForm" class="px-10 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 hover:shadow-indigo-300 transition-all active:scale-95">Desplegar</button>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-[380px] h-full flex flex-col gap-4">
                <div class="bg-white border border-slate-200/60 rounded-[2.5rem] flex-1 flex flex-col overflow-hidden shadow-xl shadow-slate-200/50">
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Real-Time View</h3>
                        <span class="text-[9px] font-bold text-indigo-600 bg-white px-3 py-1 rounded-full border border-indigo-100 shadow-sm uppercase">Sincronizado</span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col overflow-hidden">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black text-lg shadow-lg">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900 leading-none tracking-tight">{{ Auth::user()->name }}</p>
                                <p class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-widest opacity-60">Just now • Draft</p>
                            </div>
                        </div>

                        <div class="space-y-4 flex-1 overflow-y-auto custom-scrollbar pr-1">
                            <p id="previewText" class="text-slate-600 text-sm leading-relaxed whitespace-pre-line font-medium italic opacity-50">Escribe para previsualizar...</p>
                            <div id="previewMedia" class="rounded-[2rem] overflow-hidden bg-slate-50 border border-dashed border-slate-200 aspect-square flex items-center justify-center shadow-inner">
                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em]">Multimedia Void</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1e293b] rounded-[2rem] p-5 shadow-xl flex items-center gap-4">
                    <div class="p-2 bg-indigo-500/20 rounded-lg">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <p id="viralTip" class="text-[11px] text-slate-400 font-medium italic leading-snug">Los videos cortos tienen un 60% más de alcance.</p>
                </div>
            </div>

        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        select { background-image: none !important; }
        @keyframes fade-in { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .animate-fade-in { animation: fade-in 0.3s ease-out forwards; }
    </style>

    <script>
        const messageInput = document.getElementById('messageInputArea');
        const previewText = document.getElementById('previewText');
        const charCounter = document.getElementById('charCounter');

        messageInput.addEventListener('input', () => {
            const val = messageInput.value;
            previewText.textContent = val || "Escribe para previsualizar...";
            previewText.style.opacity = val ? "1" : "0.5";
            previewText.classList.toggle('italic', !val);
            charCounter.textContent = `${val.length} / 2000`;
            charCounter.classList.toggle('text-red-500', val.length > 1900);
        });

        const input = document.getElementById('mediaInput');
        const dropContent = document.getElementById('dropContent');
        const previewMedia = document.getElementById('previewMedia');
        const dropHint = document.getElementById('dropHint');
        let selectedFiles = [];

        input.addEventListener('change', (e) => {
            // Concatenar nuevos archivos a los ya seleccionados para permitir "cargar más"
            const newFiles = Array.from(e.target.files);
            selectedFiles = [...selectedFiles, ...newFiles];
            renderPreview();
        });

        function renderPreview() {
            dropHint.style.display = selectedFiles.length ? 'none' : 'block';
            dropContent.innerHTML = '';
            previewMedia.innerHTML = '';

            if(!selectedFiles.length) {
                previewMedia.innerHTML = '<span class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em]">Multimedia Void</span>';
                return;
            }

            selectedFiles.forEach((file, index) => {
                const url = URL.createObjectURL(file);
                const isVideo = file.type.startsWith('video');

                // Miniatura para el Dropzone
                const item = document.createElement('div');
                item.className = "relative aspect-square rounded-xl overflow-hidden border-2 border-white shadow-md group animate-fade-in";
                item.innerHTML = `
                    ${isVideo ? `<div class="w-full h-full bg-slate-200 flex items-center justify-center"><svg class="w-6 h-6 text-slate-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.5 11.5l-5-3v6l5-3z"/></svg></div>` : `<img src="${url}" class="w-full h-full object-cover" />`}
                    <button type="button" onclick="removeFile(${index})" class="absolute top-1 right-1 bg-red-500 text-white rounded-lg w-5 h-5 flex items-center justify-center text-[10px] shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">✕</button>
                `;
                dropContent.appendChild(item);

                // Preview principal (solo el primero)
                if(index === 0) {
                    previewMedia.innerHTML = isVideo
                        ? `<video src="${url}" class="w-full h-full object-cover" autoplay muted loop></video>`
                        : `<img src="${url}" class="w-full h-full object-cover animate-fade-in" />`;
                }
            });

            syncInput();
        }

        function removeFile(i) {
            selectedFiles.splice(i, 1);
            renderPreview();
        }

        function syncInput() {
            // Sincronizar los archivos reales con el input file para que el backend los reciba
            const dt = new DataTransfer();
            selectedFiles.forEach(f => dt.items.add(f));
            input.files = dt.files;
        }

        function handleNetworkChange() {
            const net = document.getElementById('networkSelect').value;
            const tips = { facebook: "Los textos largos funcionan mejor.", instagram: "¡Hashtags en el primer comentario!", tiktok: "¡El gancho de 3 segundos es vital!" };
            document.getElementById('viralTip').textContent = tips[net] || tips.facebook;
        }

        function schedulePost() {
            const date = prompt('YYYY-MM-DD HH:MM');
            if (date) { document.getElementById('scheduled_at').value = date; document.querySelector('form').submit(); }
        }

        document.getElementById('publishBtn').addEventListener('click', function() {
            if(document.getElementById('publishForm').checkValidity()) {
                this.innerHTML = `<svg class="animate-spin h-3 w-3 text-white inline mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> DESPLEGANDO...`;
            }
        });
    </script>
</x-app-layout>
