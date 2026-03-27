<tbody wire:poll.2s>
    @php
        $firstMenungguIndex = $antrian->sortBy('created_at')->search(function ($item) {
            return $item->status == 'menunggu';
        });
    @endphp

    

    @foreach ($antrian->sortBy('created_at') as $index => $a)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer">
            <td class="font-medium text-gray-900 dark:text-gray-100 whitespace-nowrap px-6 py-4">
                {{ $a->nomor }}
            </td>

            <td class="px-6 py-4">
                <span
                    class="inline-block px-2 py-1 rounded text-xs font-semibold 
                    {{ $a->status == 'menunggu'
                        ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'
                        : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' }}">
                    {{ ucfirst($a->status) }}
                </span>
            </td>

            <td class="px-6 py-4">
                @if ($a->status == 'menunggu' && $index === $firstMenungguIndex)
                    <div class="flex flex-wrap gap-2">
                        @foreach ($lokets->where('is_active', true) as $loket)
                            <a href="{{ route('antrian.panggil', ['id' => $a->id, 'loket' => $loket->id]) }}"
                                class="text-blue-700 bg-blue-100 hover:bg-blue-200 dark:text-blue-300 dark:bg-blue-900 dark:hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center">
                                Panggil {{ $loket->nama }}
                            </a>
                        @endforeach
                    </div>
                @elseif ($a->status == 'menunggu')
                    <span class="text-yellow-700 dark:text-yellow-300 font-semibold">
                        Menunggu giliran
                    </span>
                @else
                    <span class="text-green-700 dark:text-green-300 font-semibold">
                        Dipanggil di {{ $a->loket->nama }}
                    </span>
                @endif
            </td>
        </tr>
    @endforeach
</tbody>
