<x-layoutadmin>
    <div class="p-4 sm:ml-64">
        <div class="flex justify-center items-start min-h-[80vh] mt-14">
            <div
                class="w-full max-w-4xl bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">
                <h1 class="text-3xl font-bold text-center text-blue-700 dark:text-blue-300 mb-6">Sistem Antrian (Admin)
                </h1>
                @if (session('success'))
                    <div
                        class="mb-6 p-3 rounded-lg bg-blue-100 text-blue-800 text-center dark:bg-blue-900 dark:text-blue-200 shadow">
                        {{ session('success') }}
                    </div>
                @endif
                {{-- Jika ada nomor yang dipanggil --}}
                @if (session('panggil'))
                    <script>
                        let nomor = "{{ session('panggil') }}";
                        let loket = "{{ session('loket') }}";
                        let msg = new SpeechSynthesisUtterance("Nomor antrian " + nomor + ", silakan menuju loket " + loket);
                        msg.lang = "id-ID";
                        msg.rate = 1;
                        msg.pitch = 1;
                        window.speechSynthesis.cancel();
                        window.speechSynthesis.speak(msg);
                    </script>
                @endif

                <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">Daftar Antrian</h2>
                <div class="overflow-x-auto mb-6">
                    <table id="table-antrian"
                        class="min-w-full text-sm text-left text-gray-500 border border-gray-200 rounded-lg dark:border-gray-700 dark:text-gray-400 shadow">
                        <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3 border-b">No</th>
                                <th class="px-6 py-3 border-b">Status</th>
                                <th class="px-6 py-3 border-b">Aksi</th>
                            </tr>
                        </thead>
                        @livewire('daftar-antrian')
                    </table>
                </div>

                <p class="text-center mt-4">
                    <a href="{{ route('antrian.guest') }}" class="text-blue-600 hover:underline font-medium">⬅ Kembali
                        ke Guest</a>
                </p>
            </div>
        </div>
    </div>
</x-layoutadmin>
