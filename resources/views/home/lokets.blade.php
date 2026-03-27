<x-layoutadmin>
 <div class="p-4 sm:ml-64">
        <div class="flex justify-center items-start min-h-[80vh] mt-14">
            <div
                class="w-full max-w-4xl bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">
        <h1 class="text-2xl font-bold mb-6">Manajemen Loket</h1>

        {{-- Form tambah loket --}}
        <form action="{{ route('lokets.store') }}" method="POST" class="mb-6 p-4 bg-gray-100 rounded-lg">
            @csrf
            <div class="flex gap-4 items-center">
                <input type="text" name="nama" placeholder="Nama Loket"
                    class="p-2 border rounded w-1/3" required>
                <select name="kategori" class="p-2 border rounded">
                    <option value="teller">Teller</option>
                    <option value="cs">Customer Service</option>
                </select>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" checked>
                    <span>Aktif</span>
                </label>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Tambah</button>
            </div>
        </form>

        {{-- Tabel daftar loket --}}
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 p-2">Nama</th>
                    <th class="border border-gray-300 p-2">Kategori</th>
                    <th class="border border-gray-300 p-2">Status</th>
                    <th class="border border-gray-300 p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lokets as $loket)
                    <tr>
                        <td class="border border-gray-300 p-2">{{ $loket->nama }}</td>
                        <td class="border border-gray-300 p-2">{{ ucfirst($loket->kategori) }}</td>
                        <td class="border border-gray-300 p-2">
                            <form action="{{ route('lokets.toggle', $loket) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="px-3 py-1 rounded {{ $loket->is_active ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                    {{ $loket->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="border border-gray-300 p-2 flex gap-2">
                            {{-- Edit --}}
                            <form action="{{ route('lokets.update', $loket) }}" method="POST"
                                class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama" value="{{ $loket->nama }}" class="p-1 border rounded">
                                <select name="kategori" class="p-1 border rounded">
                                    <option value="teller" {{ $loket->kategori == 'teller' ? 'selected' : '' }}>Teller</option>
                                    <option value="cs" {{ $loket->kategori == 'cs' ? 'selected' : '' }}>Customer Service</option>
                                </select>
                                <label class="flex items-center gap-1">
                                    <input type="checkbox" name="is_active" {{ $loket->is_active ? 'checked' : '' }}>
                                    <span>Aktif</span>
                                </label>
                                <button type="submit"
                                    class="px-3 py-1 bg-yellow-500 text-white rounded">Update</button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('lokets.destroy', $loket) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus loket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
            </div>
        </div>
 </div>
</x-layoutadmin>
