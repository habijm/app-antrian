<div class="grid grid-cols-2 gap-2 " wire:poll.1s>
    <div>
        <div class="flex flex-col">
            <div class="py-2 px-6 bg-white rounded-lg shadow ring-1 ring-gray-200 mb-4">
                <div class="flex items-center gap-4">
                    <img src="image/bri.png" class="rounded w-14 h-14 object-contain bg-white" alt="Logo BRI" />
                    <div class="flex flex-col">
                        <h1 class="font-bold text-lg leading-tight">Cabang BRI Daerah Wakanda</h1>
                        <p class="text-sm text-gray-600">Jl. Raya Tanah Abang No.1, Jakarta</p>
                    </div>
                </div>
            </div>
            <div class="py-3 px-6 bg-white rounded-lg shadow ring-1 ring-gray-200 mb-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-xl font-black bg-teal-500 px-4 py-2 rounded text-white">Teller</h1>
                    <p class="text-sm text-gray-600 bg-yellow-100 rounded px-2 py-1">Antrian Dipanggil</p>
                </div>
                <div class="flex justify-center items-center ">
                    <div class="text-center">
                        <p class="text-5xl font-extrabold text-teal-600">
                            {{ $antrianTellerBerikutnya?->nomor ?? 'Kosong' }}
                        </p>
                        <p class="text-base font-semibold text-teal-700 mt-2">Nomor Antrian Dipanggil</p>
                        @if ($antrianTellerBerikutnya?->kategori)
                            <span class="text-xs text-gray-400">{{ $antrianTellerBerikutnya->kategori }}</span>
                        @endif
                    </div>

                </div>
            </div>
            <div class="py-3 px-6 bg-white rounded-lg shadow ring-1 ring-gray-200 mb-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-xl font-black bg-blue-500 px-4 py-2 rounded text-white">Customer Service</h1>
                    <p class="text-sm text-gray-600 bg-yellow-100 rounded px-2 py-1">Antrian Dipanggil</p>
                </div>
                <div class="flex justify-center items-center ">
                    <div class="text-center">
                        <p class="text-5xl font-extrabold text-blue-600">
                            {{ $antrianCsBerikutnya?->nomor ?? 'Kosong' }}
                        </p>
                        <p class="text-base font-semibold text-blue-700 mt-2">Nomor Antrian Dipanggil</p>
                        @if ($antrianCsBerikutnya?->kategori)
                            <span class="text-xs text-gray-400">{{ $antrianCsBerikutnya->kategori }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="w-full aspect-video rounded-lg overflow-hidden ring-1 ring-gray-200 ">
            <video id="video-edukasi" src="video/edukasi-1.mp4" class="w-full h-full" autoplay muted loop controls
                playsinline>
                Maaf, browser Anda tidak mendukung video.
            </video>

            <script>
                // Contoh: trigger dari Livewire event 'antrian-dipanggil'
                window.addEventListener('antrian-dipanggil', function() {
                    const vid = document.getElementById('video-edukasi');
                    if (vid) {
                        vid.volume = 0.4;
                        // Kembalikan volume setelah 5 detik (atau sesuaikan durasi audio antrian)
                        setTimeout(() => {
                            vid.volume = 1;
                        }, 5000);
                    }
                });
            </script>
        </div>
    </div>

    {{-- Panel CS --}}
    <div>
        {{-- <h2 class="text-xl font-bold mb-2">Teller</h2> --}}
        <div class="grid grid-cols-2 gap-2">
            @foreach ($loketTeller as $i => $data)
                <div class="p-4 rounded-lg shadow bg-white ring-1 ring-gray-200">

                    <h3 class="text-2xl font-bold bg-teal-600 text-white px-2 py-1 rounded flex items-center gap-2">
                        <span class="flex items-center justify-center bg-white/20 rounded p-1">
                            <svg class="w-5 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z" />
                            </svg>
                        </span>
                        <span class="ml-1">{{ $data?->loket?->nama ?? 'Teller ' . $i }}</span>
                    </h3>

                    <p class="text-6xl font-extrabold tracking-wider text-teal-700 text-center my-3">
                        {{ $data?->nomor ?? 'Kosong' }}</p>

                </div>
            @endforeach
        </div>
    </div>
    <div>
        {{-- <h2 class="text-xl font-bold mb-2">Customer Service</h2> --}}
        <div class="grid grid-cols-2 gap-2">
            @foreach ($loketCs as $i => $data)
                <div class="p-4 rounded-lg shadow bg-white ring-1 ring-gray-200">
                    <h3 class="text-2xl font-bold bg-blue-600 text-white px-2 py-1 rounded flex items-center gap-2">
                        <span class="flex items-center justify-center bg-white/20 rounded p-1">
                            <svg class="w-5 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z" />
                            </svg>
                        </span>
                        <span class="ml-1">{{ $data?->loket?->nama ?? 'CS ' . $i }}</span>
                    </h3>
                    <p class="text-6xl font-extrabold tracking-wider text-blue-700 text-center my-3">
                        {{ $data?->nomor ?? 'Kosong' }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Panel Teller --}}

</div>
