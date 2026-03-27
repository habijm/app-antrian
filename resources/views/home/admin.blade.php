<x-layoutadmin>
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
    <div class="p-4 sm:ml-64">
        <div class="p-4 rounded-lg mt-14 dark:border-gray-700">
            <div class=" mb-2">
                <h1 class="text-3xl font-bold text-gray-700 dark:text-white mb-8 ">Loket Panggilan Antrian</h1>
                <div class="flex items-center gap-2"> <span
                        class=" p-2 rounded-sm bg-gradient-to-r from-blue-400 to-blue-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.5 8.43A4.985 4.985 0 0 1 17 12a4.984 4.984 0 0 1-1.43 3.5m2.794 2.864A8.972 8.972 0 0 0 21 12a8.972 8.972 0 0 0-2.636-6.364M12 6.135v11.73a1 1 0 0 1-1.64.768L6 15H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h2l4.36-3.633a1 1 0 0 1 1.64.768Z" />
                        </svg> </span>
                    <div class="flex flex-col "> <span class="text-gray-700">Loket Panggilan Antrian</span> <span
                            class="text-gray-500 text-xs">Teller</span> </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="grid grid-cols-2 items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 gap-4">
                    @foreach ($lokets->where('kategori', 'teller') as $loket)
                        <div
                            class="w-full bg-white ring-1 ring-gray-200 p-4 rounded-lg flex flex-col items-center justify-center hover:bg-blue-500 group">
                            <h2
                                class="text-xl font-bold text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors">
                                {{ $loket->nama }}</h2>
                            <h2
                                class="text-xs font-light text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors">
                                {{ $loket->kategori }}</h2>
                            <h2
                                class="text-xs font-normal text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors flex items-center gap-2">
                                @if ($loket->is_active)
                                    <span class="inline-block w-4 h-2 bg-green-500 rounded-full"></span> <span
                                        class="text-green-500">Aktif</span>
                                @else
                                    <span class="inline-block w-4 h-2 bg-red-500 rounded-full"></span> <span
                                        class="text-red-500">Tidak Aktif</span>
                                @endif
                            </h2>
                        </div>
                    @endforeach
                </div>
                <div class="grid grid-cols-2 items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 gap-4">
                    @foreach ($lokets->where('kategori', 'cs') as $loket)
                        <div
                            class="w-full bg-white ring-1 ring-gray-200 p-4 rounded-lg flex flex-col items-center justify-center hover:bg-blue-500 group">
                            <h2
                                class="text-xl font-bold text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors">
                                {{ $loket->nama }}</h2>
                            <h2
                                class="text-xs font-normal text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors">
                                {{ $loket->kategori }}</h2>
                            <h2
                                class="text-xs font-normal text-gray-700 dark:text-gray-200 group-hover:text-white transition-colors flex items-center gap-2">
                                @if ($loket->is_active)
                                    <span class="inline-block w-4 h-2 bg-green-500 rounded-full"></span> <span
                                        class="text-green-500">Aktif</span>
                                @else
                                    <span class="inline-block w-4 h-2 bg-red-500 rounded-full"></span> <span
                                        class="text-red-500">Tidak Aktif</span>
                                @endif
                            </h2>
                        </div>
                    @endforeach
                </div>
                <div class="grid gap-3 dark:bg-gray-800">

                    @livewire('antrian-terakhir')
                    <div class="">

                        @livewire('panggil-berikutnya')

                    </div>
                </div>
                <div class=" rounded-lg  mb-4 dark:border-gray-700 ring-1 ring-gray-200">


                    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab"
                            data-tabs-toggle="#default-tab-content" role="tablist">
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="profile-tab"
                                    data-tabs-target="#profile" type="button" role="tab" aria-controls="profile"
                                    aria-selected="false">Antrian Per Hari</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button
                                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                    id="dashboard-tab" data-tabs-target="#dashboard" type="button" role="tab"
                                    aria-controls="dashboard" aria-selected="false">Dashboard</button>
                            </li>

                        </ul>
                    </div>
                    <div id="default-tab-content" >
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="profile" role="tabpanel"
                            aria-labelledby="profile-tab">
                           @livewire('chart-antrian-kategori')
                         
                        </div>
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="dashboard" role="tabpanel"
                            aria-labelledby="dashboard-tab">
                            <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the
                                <strong class="font-medium text-gray-800 dark:text-white">Dashboard tab's associated
                                    content</strong>. Clicking another tab will toggle the visibility of this one for
                                the next. The tab JavaScript swaps classes to control the content visibility and
                                styling.
                            </p>
                        </div>

                    </div>



                </div>
                <div class="flex items-center justify-center mb-4 rounded-sm bg-gray-50 dark:bg-gray-800">

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 h-28">
                            <p class="text-2xl text-gray-400 dark:text-gray-500"> <svg class="w-3.5 h-3.5"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 18 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M9 1v16M1 9h16" />
                                </svg> </p>
                        </div>
                        <div class="flex items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 h-28">
                            <p class="text-2xl text-gray-400 dark:text-gray-500"> <svg class="w-3.5 h-3.5"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 18 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M9 1v16M1 9h16" />
                                </svg> </p>
                        </div>
                        <div class="flex items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 h-28">
                            <p class="text-2xl text-gray-400 dark:text-gray-500"> <svg class="w-3.5 h-3.5"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 18 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M9 1v16M1 9h16" />
                                </svg> </p>
                        </div>
                        <div class="flex items-center justify-center rounded-sm bg-gray-50 dark:bg-gray-800 h-28">
                            <p class="text-2xl text-gray-400 dark:text-gray-500"> <svg class="w-3.5 h-3.5"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 18 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M9 1v16M1 9h16" />
                                </svg> </p>
                        </div>
                    </div>
                </div>
            </div> @livewireScripts @livewireStyles
</x-layoutadmin>


