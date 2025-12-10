<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Costumer</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-6">Edit Data Costumer</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('costumers.update', $costumer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-1">Nama</label>
                <input type="text" name="nama"
                    value="{{ $costumer->nama }}"
                    class="w-full border rounded-lg p-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Alamat</label>
                <textarea name="alamat"
                    class="w-full border rounded-lg p-2"
                    rows="3"
                    required>{{ $costumer->alamat }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Nomor HP</label>
                <input type="text" name="no_hp"
                    value="{{ $costumer->no_hp }}"
                    class="w-full border rounded-lg p-2"
                    required>
            </div>

            <button type="submit"
                class="w-full bg-yellow-500 text-white p-3 rounded-lg font-semibold hover:bg-yellow-600 transition">
                Update
            </button>
        </form>
    </div>

</body>
</html>
