<div class="min-h-screen bg-slate-50">
    @if(isset($station) && $station !== null)
        <nav class="sticky top-1 bg-white/50 backdrop-blur-md z-50">
            <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" wire:navigate class="text-blue-600 font-bold flex items-center hover:text-blue-800 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </a>
           
                <div class="flex items-center gap-4">
                    <div class="flex bg-slate-100 rounded-lg p-1 text-xs font-bold">
                        <button wire:click="$set('lang', 'id')" class="px-3 py-1 rounded-md {{ $lang == 'id' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-500' }}">ID</button>
                        <button wire:click="$set('lang', 'en')" class="px-3 py-1 rounded-md {{ $lang == 'en' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-500' }}">EN</button>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold tracking-widest uppercase {{ $station->station_class == 'A' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                        Stasiun Kelas {{ $station->station_class ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </nav>

        <article class="max-w-4xl mx-auto py-12 px-6">
            <header class="mb-12 text-center md:text-left">
                <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight">
                    {{ $station->name }}
                </h1>
                <div class="w-20 h-1 bg-blue-600 my-6 mx-auto md:mx-0 rounded-full"></div>
                <p class="text-xl text-slate-500 italic font-light leading-relaxed">
                    {{ $lang == 'id' ? "Selamat datang di profil informasi " . $station->name : "Welcome to the information profile of " . $station->name }}
                </p>
            </header>

            <div class="grid gap-8">
                <section class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Deskripsi Umum
                    </h2>
                    <div class="text-slate-600 text-lg leading-relaxed prose prose-slate max-w-none">
    {!! $station->description[$lang] ?: $station->description['id'] !!}
</div>
                </section>

                <section class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Sejarah & Warisan
                    </h2>
                    <div class="text-slate-600 text-lg leading-relaxed prose prose-slate max-w-none">
                        {!! $station->history[$lang] ?? 'Informasi sejarah belum tersedia.' !!}
                    </div>
                </section>
            </div>

            <footer class="mt-16 text-center text-slate-400 text-sm">
                <p>&copy; 2026 Profil Stasiun Jabodetabek. Data diperbarui melalui Filament Admin.</p>
            </footer>
        </article>
    @else
        <div class="flex items-center justify-center min-h-screen bg-white">
            <div class="text-center px-6">
                <div class="bg-slate-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Data Stasiun Tidak Ditemukan</h2>
                <p class="text-slate-500 mt-2">Slug mungkin salah atau data sudah dihapus dari database.</p>
                <a href="/" wire:navigate class="mt-8 inline-block bg-blue-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @endif
</div>