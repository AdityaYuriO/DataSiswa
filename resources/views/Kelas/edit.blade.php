<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kelas - KelasManager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white bg-opacity-20">
                        <i class="fas fa-chalkboard-teacher text-white"></i>
                    </div>
                    <span class="text-white text-xl font-bold tracking-tight">KelasManager</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('kelas.index') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        <i class="fas fa-list mr-2"></i>Data Kelas
                    </a>
                    <a href="{{ route('kelas.create') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Kelas
                    </a>
                    <a href="#" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        <i class="fas fa-chart-bar mr-2"></i>Dashboard
                    </a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-gray-200 text-sm">
                        <i class="fas fa-user-circle mr-1"></i> Admin Panel
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('kelas.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('kelas.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                                Data Kelas
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-blue-600 md:ml-2">
                                Edit Kelas
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Edit Data Kelas
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Perbarui informasi kelas untuk menjaga data tetap akurat dan terbaru
                </p>
            </div>

            <!-- Form Card -->
            <div class="flex justify-center">
                <div class="w-full max-w-2xl">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Card Header -->
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center">
                                    <i class="fas fa-edit text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h2 class="text-xl font-bold text-gray-800">
                                        Formulir Edit Kelas
                                    </h2>
                                    <p class="text-gray-600 text-sm">
                                        ID Kelas: <span class="font-semibold">{{ $kelas->id }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="px-8 py-6 space-y-6">
                            @csrf
                            @method('PUT')

                            <!-- Form Validation Errors (if any) -->
                            @if ($errors->any())
                            <div class="rounded-lg bg-red-50 border-l-4 border-red-500 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-red-500 mt-0.5"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800">
                                            Terdapat {{ $errors->count() }} kesalahan dalam pengisian
                                        </h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <ul class="list-disc pl-5 space-y-1">
                                                @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Success Message (if any) -->
                            @if(session('success'))
                            <div class="rounded-lg bg-green-50 border-l-4 border-green-500 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-green-700 font-medium">
                                            {{ session('success') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Nama Kelas -->
                            <div>
                                <label for="nama_kelas" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-chalkboard mr-2 text-blue-500"></i>
                                        Nama Kelas
                                    </span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-school text-gray-400"></i>
                                    </div>
                                    <input
                                        type="text"
                                        id="nama_kelas"
                                        name="nama_kelas"
                                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                                        class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                        placeholder="Contoh: XII IPA 1"
                                        required
                                    >
                                </div>
                                <p class="mt-1 text-xs text-gray-500">
                                    Masukkan nama kelas dengan format yang sesuai, contoh: "XII IPA 1" atau "X MIPA 2"
                                </p>
                            </div>

                            <!-- Jurusan -->
                            <div>
                                <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>
                                        Jurusan
                                    </span>
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
                                    @php
                                        $jurusanOptions = ['IPA', 'IPS', 'Bahasa', 'TKJ', 'MM', 'RPL', 'Akuntansi', 'Lainnya'];
                                        $currentJurusan = old('jurusan', $kelas->jurusan);
                                    @endphp

                                    @foreach($jurusanOptions as $jurusan)
                                    <label class="relative flex items-center p-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 transition duration-150">
                                        <input
                                            type="radio"
                                            name="jurusan"
                                            value="{{ $jurusan }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                                            {{ $currentJurusan == $jurusan ? 'checked' : '' }}
                                            onchange="document.getElementById('jurusan_lainnya').style.display = this.value === 'Lainnya' ? 'block' : 'none';"
                                        >
                                        <span class="ml-3 text-sm font-medium text-gray-700">
                                            {{ $jurusan }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>

                                <!-- Input untuk jurusan lainnya -->
                                <div id="jurusan_lainnya" class="{{ $currentJurusan && !in_array($currentJurusan, $jurusanOptions) ? 'block' : 'hidden' }}">
                                    <label for="jurusan_custom" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-pen mr-2 text-blue-500"></i>
                                            Jurusan Lainnya
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-tag text-gray-400"></i>
                                        </div>
                                        <input
                                            type="text"
                                            id="jurusan_custom"
                                            name="jurusan_custom"
                                            value="{{ $currentJurusan && !in_array($currentJurusan, $jurusanOptions) ? $currentJurusan : '' }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Masukkan nama jurusan"
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Info Tambahan -->
                            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-blue-800">
                                            Informasi
                                        </h3>
                                        <div class="mt-2 text-sm text-blue-700">
                                            <p>
                                                Pastikan data yang diinput sudah benar sebelum menyimpan perubahan.
                                                Perubahan akan langsung tersimpan di database.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-6 border-t border-gray-200">
                                <a href="{{ route('kelas.index') }}"
                                   class="inline-flex justify-center items-center px-5 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    <i class="fas fa-times mr-2"></i>
                                    Batal
                                </a>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center items-center px-5 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5"
                                >
                                    <i class="fas fa-save mr-2"></i>
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Data Preview Card -->
                    <div class="mt-8 bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b">
                            <h3 class="text-lg font-bold text-gray-800">
                                <i class="fas fa-eye mr-2 text-blue-500"></i>
                                Preview Data Saat Ini
                            </h3>
                        </div>
                        <div class="px-8 py-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Nama Kelas</h4>
                                    <p class="text-lg font-semibold text-gray-800">{{ $kelas->nama_kelas }}</p>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Jurusan</h4>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $kelas->jurusan == 'IPA' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $kelas->jurusan == 'IPS' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $kelas->jurusan == 'Bahasa' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ !in_array($kelas->jurusan, ['IPA', 'IPS', 'Bahasa']) ? 'bg-purple-100 text-purple-800' : '' }}">
                                        <i class="fas fa-graduation-cap mr-1.5"></i>
                                        {{ $kelas->jurusan }}
                                    </span>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">ID Kelas</h4>
                                    <p class="text-lg font-semibold text-gray-800">{{ $kelas->id }}</p>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Terakhir Diperbarui</h4>
                                    <p class="text-sm text-gray-600">
                                        {{ $kelas->updated_at ? $kelas->updated_at->format('d M Y, H:i') : 'Belum pernah diperbarui' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="text-gray-600 text-sm">
                    &copy; 2023 KelasManager. All rights reserved.
                </p>
                <p class="text-gray-500 text-xs mt-2">
                    Versi 1.0.0 | Sistem Manajemen Data Kelas
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript untuk Jurusan Lainnya -->
    <script>
        // Fungsi untuk menampilkan input jurusan lainnya
        function toggleJurusanLainnya() {
            const jurusanLainnya = document.querySelector('input[name="jurusan"][value="Lainnya"]');
            const jurusanLainnyaInput = document.getElementById('jurusan_lainnya');

            if (jurusanLainnya.checked) {
                jurusanLainnyaInput.style.display = 'block';
                document.getElementById('jurusan_custom').required = true;
            }
        }

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            toggleJurusanLainnya();

            // Event listener untuk radio button jurusan
            document.querySelectorAll('input[name="jurusan"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const jurusanLainnyaInput = document.getElementById('jurusan_lainnya');
                    const jurusanCustom = document.getElementById('jurusan_custom');

                    if (this.value === 'Lainnya') {
                        jurusanLainnyaInput.style.display = 'block';
                        jurusanCustom.required = true;
                    } else {
                        jurusanLainnyaInput.style.display = 'none';
                        jurusanCustom.required = false;
                        jurusanCustom.value = '';
                    }
                });
            });

            // Form submission handler
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const jurusanRadio = document.querySelector('input[name="jurusan"]:checked');
                const jurusanCustom = document.getElementById('jurusan_custom');

                if (jurusanRadio && jurusanRadio.value === 'Lainnya' && !jurusanCustom.value.trim()) {
                    e.preventDefault();
                    alert('Silakan isi jurusan lainnya');
                    jurusanCustom.focus();
                }
            });
        });
    </script>
</body>
</html>
