<div wire:poll.2s>
    <div class="mb-4 flex justify-between w-full items-center px-2">
        <div class="flex items-center gap-2">
            <span class="inline-block w-4 h-2 bg-orange-500 rounded-full"></span>
            <span class="text-xs font-semibold text-gray-700 dark:text-gray-200">Menunggu</span>
        </div>
    </div>

    {{-- Voice Announcement --}}
   <script>
    window.addEventListener('playSound', function(e) {
        let nomor = e.detail.nomor;
        let loket = e.detail.loket;

        // 🔊 Putar suara pembuka
        let beforeSound = new Audio('/mp3/Sound-Masuk.mp3');
        beforeSound.play();

        // Tambahkan jeda singkat (misalnya 300ms) sebelum mulai TTS
        setTimeout(() => {
            let msg = new SpeechSynthesisUtterance(
                "Nomor antrian " + nomor + ", silakan menuju loket " + loket
            );
            msg.lang = "id-ID";
            msg.rate = 1;
            msg.pitch = 1;

            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(msg);
        }, 2000); // delay 300ms setelah sound start
    });
</script>




    @if ($antrianBerikutnya)
        <div class="flex flex-row mb-2 gap-2">
            <div class="basis-1/3 ring-1 ring-gray-200 rounded-md items-center justify-center flex flex-col">
                <h1 class="text-center text-2xl font-bold">
                    {{ $antrianBerikutnya->nomor }}
                </h1>
            </div>

            <div class="basis-2/3 flex gap-2">
                @php
                    $kategoriNomor = null;
                    if ($antrianBerikutnya && $antrianBerikutnya->nomor) {
                        if (Str::startsWith($antrianBerikutnya->nomor, 'T')) {
                            $kategoriNomor = 'teller';
                        } elseif (Str::startsWith($antrianBerikutnya->nomor, 'C')) {
                            $kategoriNomor = 'cs';
                        }
                    }
                @endphp
                <select wire:model.live="selectedLoketId"
                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Pilih Loket --</option>
                    @if ($kategoriNomor)
                        @foreach ($lokets->where('kategori', $kategoriNomor)->where('is_active', true) as $loket)
                            <option value="{{ $loket->id }}">
                                {{ $loket->nama }} ({{ ucfirst($loket->kategori) }})
                            </option>
                        @endforeach
                    @endif
                </select>

                <button wire:click="panggil" class="px-3 py-2 bg-blue-600 text-white rounded-lg disabled:opacity-50"
                    :disabled="!@this.selectedLoketId">
                    Panggil
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="mt-2 text-green-600 text-sm">
                {{ session('message') }}
            </div>
        @endif
    @else
        <div class="flex flex-col items-center justify-center py-8">
            <h1 class="text-2xl font-bold text-gray-400">Tidak ada antrian berikutnya</h1>
            <select class="w-full rounded-lg border-gray-300 mt-4 bg-gray-100 text-gray-400" disabled>
                <option>-- Pilih Loket --</option>
            </select>
        </div>
    @endif
</div>
