<div class="ring-1 ring-gray-200 rounded-lg p-4" wire:poll.1000ms>
    <div class="flex justify-between w-full items-center mb-16 px-2">
        <h1 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            Nomor Antrian Saat ini
        </h1>
        <div class="flex items-center gap-2">
            <span class="inline-block w-4 h-2 bg-green-500 rounded-full"></span>
            <span class="text-xs font-semibold text-gray-700 dark:text-gray-200">
                Sedang Dilayani
            </span>
        </div>
    </div>

    <div class="grid w-full items-center justify-center mb-12">
        <div
            class="relative inline-flex items-center px-8 py-12 text-sm font-medium text-center text-white bg-gradient-to-r from-blue-400 to-blue-700 rounded-xl shadow-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            <h1 class="text-7xl tracking-widest">
                {{ $antrianTerakhir ? $antrianTerakhir->nomor : '-' }}
            </h1>
            @if ($antrianTerakhir)
                <div
                    class="absolute inline-flex items-center justify-center w-8 h-8 text-xs font-bold text-white bg-green-500 border-2 border-white rounded-full -top-3 -end-3 dark:border-gray-900">
                    <svg class="w-4 h-4 text-white dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                </div>
            @endif
        </div>

        <div class="flex flex-col items-center justify-center">
            @if ($antrianTerakhir && $antrianTerakhir->loket)
                <span class="mt-4 block text-lg font-semibold text-blue-600 dark:text-blue-400">
                    {{ $antrianTerakhir->loket->nama }}
                </span>
                <button wire:click="panggilUlang"
                    class="mt-4 flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg shadow-md hover:from-blue-600 hover:to-blue-700 active:scale-95 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <svg class="w-5 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.651 7.65a7.131 7.131 0 0 0-12.68 3.15M18.001 4v4h-4m-7.652 8.35a7.13 7.13 0 0 0 12.68-3.15M6 20v-4h4" />
                    </svg>
                    <span>Panggil Ulang</span>
                </button>
            @else
                <span class="mt-4 block text-lg font-semibold text-gray-400">-</span>
            @endif
        </div>
        <script>
            window.addEventListener('panggilUlang', function(e) {
                let nomor = e.detail.nomor;
                let loket = e.detail.loket;

                // 🔊 Suara pembuka
                let beforeSound = new Audio('/mp3/Sound-Masuk.mp3');
                beforeSound.play();

                // Delay singkat sebelum TTS
                setTimeout(() => {
                    let msg = new SpeechSynthesisUtterance(
                        " Panggilan Ulang. Nomor antrian " + nomor + ", silakan menuju loket " + loket
                    );
                    msg.lang = "id-ID";
                    msg.rate = 1;
                    msg.pitch = 1;

                    window.speechSynthesis.cancel();
                    window.speechSynthesis.speak(msg);
                }, 2000);
            });
        </script>

    </div>
</div>
