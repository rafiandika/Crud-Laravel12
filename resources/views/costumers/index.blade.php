<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Costumer</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-md">

        <h1 class="text-2xl font-bold mb-6">Daftar Costumer</h1>

        
        @if (session('succes'))
            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded-lg">
                {{ session('succes') }}
            </div>
        @endif

        
        <a href="{{ route('costumers.create') }}"
           class="mb-4 inline-block bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-blue-800 transition">
            + Tambah Costumer
        </a>

        
        <table class="w-full border mt-4">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-3 py-2 text-left">Nama</th>
                    <th class="border px-3 py-2 text-left">Alamat</th>
                    <th class="border px-3 py-2 text-left">No HP</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($costumers as $costumer)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="border px-3 py-2">{{ $costumer->nama }}</td>
                        <td class="border px-3 py-2">{{ $costumer->alamat }}</td>
                        <td class="border px-3 py-2">{{ $costumer->no_hp }}</td>

                        <td class="border px-3 py-2 text-center space-x-2">

                            
                            <a href="{{ route('costumers.edit', $costumer->id) }}"
                               class="bg-yellow-500 text-white px-4 py-1 rounded-md font-semibold shadow hover:bg-yellow-600 transition">
                                ✏️ Edit
                            </a>

                            
                            <form action="{{ route('costumers.destroy', $costumer->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-600 text-white px-4 py-1 rounded-md font-semibold shadow hover:bg-red-700 transition">
                                    🗑️ Delete
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-600">
                            Belum ada data costumer
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

</body>
</html>
