<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind --}}
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <header class="bg-blue-600 text-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">
                Manajemen Siswa
            </h1>
            <nav class="space-x-4">
                <a href="/siswa" class="hover:underline">Data Siswa</a>
                <a href="/siswa/create" class="hover:underline">Tambah Siswa</a>
            </nav>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="flex items-center justify-center py-10">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Edit Data Siswa
            </h2>

            <form action="/siswa/{{ $siswa->id }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Nis -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        NIS
                    </label>
                    <input
                        type="text"
                        name="nis"
                        value="{{ $siswa->nis }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- nama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ $siswa->nama }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Id Kelas
                    </label>
                    <input
                        type="text"
                        name="id_kelas"
                        value="{{ $siswa->id_kelas }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Jenis Kelamin
                    </label>
                    <input
                        type="text"
                        name="jenis_kelamin"
                        value="{{ $siswa->jenis_kelamin }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat
                    </label>
                    <input
                        type="text"
                        name="alamat"
                        value="{{ $siswa->alamat }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        No HP
                    </label>
                    <input
                        type="text"
                        name="no_telephone"
                        value="{{ $siswa->no_telephone }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- Button -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="/siswa"
                    class="px-4 py-2 rounded-lg bg-gray-300 text-gray-800 hover:bg-gray-400 transition">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white
                            hover:bg-blue-700 transition font-semibold">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
