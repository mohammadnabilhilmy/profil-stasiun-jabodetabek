<div class="min-h-screen bg-slate-50 py-12 px-6" x-data="{ openMap: false }">
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-12">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 to-blue-500 p-8 text-white shadow-xl cursor-pointer hover:scale-[1.01] transition-all duration-300" @click="openMap = true">
                <div class="relative z-10 md:w-2/3">
                    <h2 class="text-3xl font-bold mb-2">Peta Rute KRL Jabodetabek & Merak</h2>
                    <p class="text-blue-50 opacity-90 text-lg">Klik untuk melihat peta jaringan kereta terbaru secara penuh.</p>
                </div>
                <div class="absolute right-0 top-0 h-full w-1/3 flex items-center justify-center opacity-20 -mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-40 w-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L16 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
            </div>

            <div x-show="openMap" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-cloak 
                 class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/95 p-4" 
                 @click="openMap = false" 
                 @keydown.escape.window="openMap = false">
                
                <button class="absolute top-6 right-6 text-white text-4xl hover:text-red-400 transition-colors">&times;</button>
                
                <img src="{{ asset('img/peta-rute-jabodetabek.jpeg') }}" 
                     class="max-w-full max-h-full rounded-xl shadow-2xl object-contain border-4 border-white/10"
                     alt="Peta Rute KRL Jabodetabek">
            </div>
        </div>

        <header class="mb-8">
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Pilih Stasiun</h1>
            <p class="mt-2 text-slate-600">Daftar stasiun Kereta Commuter Indonesia.</p>
        </header>

      <div class="py-10 px-6 bg-slate-50 min-h-screen"> 
    <h2 class="text-3xl font-black text-slate-800 mb-10 flex items-center">
        <span class="w-3 h-10 bg-orange-500 rounded-full mr-4"></span>
        Lin Tangerang
    </h2>

    <div class="relative">
        <div class="absolute left-[19px] top-5 bottom-5 w-1.5 bg-orange-500 rounded-full"></div>

        <div class="flex flex-col gap-8">
            @foreach($stations as $item)
                <div class="relative flex items-center group">
                    
                    <div class="z-10 w-10 h-10 rounded-full border-4 border-orange-500 bg-white flex items-center justify-center font-bold text-slate-700 text-xs shadow-md group-hover:scale-110 transition-transform">
                        {{ ($stations->count() + 1) - $loop->iteration }}
                    </div>

                    <div class="ml-6 w-fit min-w-[220px]"> 
                        <a href="/stasiun/{{ $item->slug }}" wire:navigate 
                           class="block px-6 py-4 bg-white border-2 border-slate-200 rounded-2xl shadow-sm hover:border-orange-400 hover:shadow-md transition-all duration-300">
                            
                            <h3 class="text-xl font-extrabold text-slate-800 group-hover:text-orange-600 transition-colors whitespace-nowrap">
                                {{ $item->name }}
                            </h3>
                            
                            @if($userLat)
                                <div class="text-[11px] font-bold text-green-600 flex items-center mt-2 bg-green-50 px-2 py-1 rounded-md w-fit">
                                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></span>
                                    {{ $this->calculateDistance($item->latitude, $item->longitude) }} KM
                                </div>
                            @endif
                        </a>
                    </div>

                    @if(in_array($item->name, ['Duri', 'Batu Ceper']))
                        <div class="ml-4 w-9 h-9 rounded-full border-2 border-slate-800 flex items-center justify-center text-[10px] font-black shadow-sm bg-white shrink-0">
                            A
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:navigated', () => {
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition((position) => {
                @this.call('updateLocation', position.coords.latitude, position.coords.longitude);
            });
        }
    });
</script>