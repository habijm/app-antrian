<x-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div
                class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12 mb-8">
                <h1 class="text-gray-900 dark:text-white text-3xl md:text-5xl font-extrabold mb-2 text-center">Tiket
                    Antrian</h1>
                <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-6 text-center">Sentuh Layanan yang
                    diinginkan untuk mengambil nomor antrian.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="grid grid-rows-2 gap-4">
                    <div onclick="document.getElementById('form-teller').submit()"
                        class="bg-green-200 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12 cursor-pointer hover:ring-1 hover:ring-gray-300 transition-transform duration-200 active:scale-95">
                        <h2 class="text-3xl font-extrabold mb-2">Teller</h2>
                        <p>Tekan Untuk Mengambil Nomor Antrian.</p>
                        <form action="{{ route('antrian.store') }}" method="POST" id="form-teller">
                            @csrf
                            <input type="hidden" name="kategori" value="teller">
                        </form>
                    </div>
                    <div onclick="document.getElementById('form-cs').submit()"
                        class="bg-blue-200 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12 cursor-pointer hover:ring-1 hover:ring-gray-300 transition-transform duration-200 active:scale-95">
                        <h2 class="text-3xl font-extrabold mb-2">Customer Service</h2>
                        <p>Tekan Untuk Mengambil Nomor Antrian.</p>
                        <form action="{{ route('antrian.store') }}" method="POST" id="form-cs">
                            @csrf
                            <input type="hidden" name="kategori" value="cs">
                        </form>
                    </div>
                </div>
                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                    <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2 text-center">Nomor Antrian
                        Anda</h2>
                    <div class="overflow-x-auto">
                        @if (session('success'))
                            <h1
                                class="font-bold text-8xl text-blue-600 dark:text-blue-400 overflow-hidden text-center my-auto">
                                {{ session('success') }}</h1>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <script>
        document.getElementById('card-teller').addEventListener('click', function() {
            document.getElementById('form-teller').submit();
        });
        document.getElementById('card-customer-service').addEventListener('click', function() {
            document.getElementById('form-customer-service').submit();
        });
    </script> --}}
</x-layout>
