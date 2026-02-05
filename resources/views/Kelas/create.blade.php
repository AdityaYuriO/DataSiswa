<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kelas Baru - KelasManager</title>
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

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white bg-opacity-20 animate-float">
                        <i class="fas fa-chalkboard-teacher text-white text-lg"></i>
                    </div>
                    <span class="text-white text-xl font-bold tracking-tight">KelasManager</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('kelas.index') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-list mr-2"></i>Data Kelas
                    </a>
                    <a href="{{ route('kelas.create') }}" class="text-white bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Kelas
                    </a>
                    <a href="#" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-chart-bar mr-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="bg-white/80 backdrop-blur-sm shadow-sm">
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
                                Tambah Kelas Baru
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
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 mb-4 shadow-lg">
                    <i class="fas fa-plus text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Tambah Kelas Baru
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Isi formulir di bawah untuk menambahkan data kelas baru ke dalam sistem
                </p>
            </div>

            <!-- Form Card -->
            <div class="flex justify-center">
                <div class="w-full max-w-2xl">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Card Header -->
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 flex items-center justify-center">
                                    <i class="fas fa-chalkboard text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h2 class="text-xl font-bold text-gray-800">
                                        Formulir Tambah Kelas
                                    </h2>
                                    <p class="text-gray-600 text-sm">
                                        Semua bidang bertanda (<span class="text-red-500">*</span>) wajib diisi
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('kelas.store') }}" method="POST" class="px-8 py-6 space-y-6">
                            @csrf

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
                                        Nama Kelas <span class="text-red-500 ml-1">*</span>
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
                                        value="{{ old('nama_kelas') }}"
                                        class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                        placeholder="Contoh: XII IPA 1"
                                        required
                                        autofocus
                                    >
                                </div>
                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                    <i class="fas fa-lightbulb mr-1.5 text-yellow-500"></i>
                                    <span>Gunakan format: "Tingkat Jurusan Nomor", contoh: "XII IPA 1" atau "X MIPA 2"</span>
                                </div>
                            </div>

                            <!-- Jurusan -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>
                                        Jurusan <span class="text-red-500 ml-1">*</span>
                                    </span>
                                </label>

                                <!-- Jurusan Options Grid -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
                                    @php
                                        $jurusanOptions = [
                                            ['value' => 'IPA', 'icon' => 'fa-flask', 'color' => 'blue'],
                                            ['value' => 'IPS', 'icon' => 'fa-globe-americas', 'color' => 'green'],
                                            ['value' => 'Bahasa', 'icon' => 'fa-language', 'color' => 'yellow'],
                                            ['value' => 'TKJ', 'icon' => 'fa-desktop', 'color' => 'purple'],
                                            ['value' => 'RPL', 'icon' => 'fa-code', 'color' => 'indigo'],
                                            ['value' => 'MM', 'icon' => 'fa-photo-video', 'color' => 'pink'],
                                            ['value' => 'Akuntansi', 'icon' => 'fa-calculator', 'color' => 'teal'],
                                            ['value' => 'Lainnya', 'icon' => 'fa-ellipsis-h', 'color' => 'gray']
                                        ];
                                        $selectedJurusan = old('jurusan');
                                    @endphp

                                    @foreach($jurusanOptions as $option)
                                    <label class="relative flex flex-col items-center p-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 transition duration-150 group">
                                        <input
                                            type="radio"
                                            name="jurusan"
                                            value="{{ $option['value'] }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 absolute top-2 right-2"
                                            {{ $selectedJurusan == $option['value'] ? 'checked' : '' }}
                                            onchange="toggleJurusanLainnya()"
                                        >
                                        <div class="h-12 w-12 rounded-full bg-{{ $option['color'] }}-100 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                            <i class="fas {{ $option['icon'] }} text-{{ $option['color'] }}-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700 text-center">
                                            {{ $option['value'] }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>

                                <!-- Input untuk jurusan lainnya -->
                                <div id="jurusan_lainnya" class="{{ $selectedJurusan == 'Lainnya' ? 'block' : 'hidden' }}">
                                    <label for="jurusan_custom" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-pen mr-2 text-blue-500"></i>
                                            Tulis Jurusan Lainnya <span class="text-red-500 ml-1">*</span>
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
                                            value="{{ old('jurusan_custom') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Masukkan nama jurusan lainnya"
                                            {{ $selectedJurusan == 'Lainnya' ? 'required' : '' }}
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Tambahan -->
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle text-blue-500 text-lg mt-1"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-blue-800">
                                            Tips Pengisian
                                        </h3>
                                        <ul class="mt-2 text-sm text-blue-700 space-y-1">
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>Pastikan nama kelas belum ada dalam sistem</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>Pilih jurusan yang paling sesuai atau tulis sendiri jika tidak ada</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>Data akan langsung tersimpan setelah tombol Simpan ditekan</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 pt-6 border-t border-gray-200">
                                <a href="{{ route('kelas.index') }}"
                                   class="inline-flex justify-center items-center px-5 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali ke Data Kelas
                                </a>
                                <div class="flex gap-3">
                                    <button
                                        type="reset"
                                        class="inline-flex justify-center items-center px-5 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5"
                                    >
                                        <i class="fas fa-redo mr-2"></i>
                                        Reset Form
                                    </button>
                                    <button
                                        type="submit"
                                        class="inline-flex justify-center items-center px-5 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5 hover:shadow-lg"
                                    >
                                        <i class="fas fa-save mr-2"></i>
                                        Simpan Kelas Baru
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Preview Card -->
                    <div class="mt-8 bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b">
                            <h3 class="text-lg font-bold text-gray-800">
                                <i class="fas fa-eye mr-2 text-blue-500"></i>
                                Preview Data Kelas
                            </h3>
                        </div>
                        <div class="px-8 py-6">
                            <div class="text-center py-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                                    <i class="fas fa-chalkboard text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-700 mb-2">
                                    Data akan muncul di sini
                                </h4>
                                <p class="text-gray-500 text-sm max-w-md mx-auto">
                                    Setelah Anda mengisi form di atas, data kelas yang akan dibuat akan muncul di sini untuk preview
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-shield-alt mr-1 text-blue-500"></i>
                    &copy; 2023 KelasManager. Dilindungi Hak Cipta.
                </p>
                <p class="text-gray-500 text-xs mt-2">
                    Sistem Manajemen Data Kelas v1.0.0
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Fungsi untuk toggle jurusan lainnya
        function toggleJurusanLainnya() {
            const jurusanLainnya = document.querySelector('input[name="jurusan"][value="Lainnya"]');
            const jurusanLainnyaInput = document.getElementById('jurusan_lainnya');
            const jurusanCustom = document.getElementById('jurusan_custom');

            if (jurusanLainnya.checked) {
                jurusanLainnyaInput.classList.remove('hidden');
                jurusanLainnyaInput.classList.add('block');
                jurusanCustom.required = true;
            } else {
                jurusanLainnyaInput.classList.remove('block');
                jurusanLainnyaInput.classList.add('hidden');
                jurusanCustom.required = false;
                jurusanCustom.value = '';
            }
        }

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            toggleJurusanLainnya();

            // Event listener untuk radio button jurusan
            document.querySelectorAll('input[name="jurusan"]').forEach(radio => {
                radio.addEventListener('change', toggleJurusanLainnya);
            });

            // Real-time preview untuk nama kelas
            const namaKelasInput = document.getElementById('nama_kelas');
            const previewNamaKelas = document.getElementById('preview_nama_kelas');

            namaKelasInput.addEventListener('input', function() {
                if (previewNamaKelas) {
                    previewNamaKelas.textContent = this.value || '[Nama Kelas]';
                }
            });

            // Form validation sebelum submit
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const jurusanRadio = document.querySelector('input[name="jurusan"]:checked');
                const jurusanCustom = document.getElementById('jurusan_custom');

                if (jurusanRadio && jurusanRadio.value === 'Lainnya' && !jurusanCustom.value.trim()) {
                    e.preventDefault();
                    alert('Silakan isi jurusan lainnya');
                    jurusanCustom.focus();
                    return false;
                }

                // Confirmation dialog
                const namaKelasValue = namaKelasInput.value.trim();
                if (!namaKelasValue) {
                    e.preventDefault();
                    alert('Silakan isi nama kelas');
                    namaKelasInput.focus();
                    return false;
                }

                return confirm(`Apakah Anda yakin ingin menambahkan kelas "${namaKelasValue}"?`);
            });

            // Reset form handler
            const resetButton = form.querySelector('button[type="reset"]');
            if (resetButton) {
                resetButton.addEventListener('click', function() {
                    if (confirm('Apakah Anda yakin ingin mereset semua data yang telah diisi?')) {
                        document.getElementById('jurusan_lainnya').classList.add('hidden');
                        document.getElementById('jurusan_lainnya').classList.remove('block');
                        document.getElementById('jurusan_custom').required = false;
                    }
                });
            }
        });
    </script>
</body>
</html>
