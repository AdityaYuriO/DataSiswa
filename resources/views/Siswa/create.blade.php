<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa Baru - KelasManager</title>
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
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white bg-opacity-20 animate-float">
                        <i class="fas fa-user-graduate text-white text-lg"></i>
                    </div>
                    <span class="text-white text-xl font-bold tracking-tight">SiswaManager</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('siswa.index') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-list mr-2"></i>Data Siswa
                    </a>
                    <a href="{{ route('siswa.create') }}" class="text-white bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Siswa
                    </a>
                    <a href="{{ route('kelas.index') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>Data Kelas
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
                        <a href="{{ route('siswa.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('siswa.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                                Data Siswa
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-blue-600 md:ml-2">
                                Tambah Siswa Baru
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
                    <i class="fas fa-user-plus text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Tambah Siswa Baru
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Lengkapi formulir di bawah ini untuk menambahkan data siswa baru ke dalam sistem
                </p>
            </div>

            <!-- Form Card -->
            <div class="flex justify-center">
                <div class="w-full max-w-4xl">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Card Header -->
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 flex items-center justify-center">
                                    <i class="fas fa-user-edit text-white text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h2 class="text-xl font-bold text-gray-800">
                                        Formulir Data Siswa
                                    </h2>
                                    <p class="text-gray-600 text-sm">
                                        Semua bidang bertanda (<span class="text-red-500">*</span>) wajib diisi
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('siswa.store') }}" method="POST" class="px-8 py-6">
                            @csrf

                            <!-- Form Validation Errors (if any) -->
                            @if ($errors->any())
                            <div class="rounded-lg bg-red-50 border-l-4 border-red-500 p-4 mb-6">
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
                            <div class="rounded-lg bg-green-50 border-l-4 border-green-500 p-4 mb-6">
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

                            <!-- Grid Layout for Form Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- NIS -->
                                <div>
                                    <label for="nis" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-id-card mr-2 text-blue-500"></i>
                                            Nomor Induk Siswa (NIS) <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-hashtag text-gray-400"></i>
                                        </div>
                                        <input
                                            type="text"
                                            id="nis"
                                            name="nis"
                                            value="{{ old('nis') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Contoh: 20230001"
                                            required
                                            autofocus
                                        >
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Masukkan NIS unik siswa (angka saja)
                                    </p>
                                </div>

                                <!-- Nama Lengkap -->
                                <div>
                                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-user mr-2 text-blue-500"></i>
                                            Nama Lengkap <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-signature text-gray-400"></i>
                                        </div>
                                        <input
                                            type="text"
                                            id="nama"
                                            name="nama"
                                            value="{{ old('nama') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Contoh: Ahmad Budi Santoso"
                                            required
                                        >
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Masukkan nama lengkap sesuai dokumen resmi
                                    </p>
                                </div>

                                <!-- ID Kelas -->
                                <div>
                                    <label for="id_kelas" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-chalkboard mr-2 text-blue-500"></i>
                                            Kelas <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-school text-gray-400"></i>
                                        </div>
                                        <select
                                            id="id_kelas"
                                            name="id_kelas"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out appearance-none"
                                            required
                                        >
                                            <option value="" disabled selected>Pilih Kelas</option>
                                            <!-- Assuming $kelasList is available from controller -->
                                            @php
                                                // Mock data for demonstration
                                                $kelasList = [
                                                    ['id' => 1, 'nama_kelas' => 'X IPA 1', 'jurusan' => 'IPA'],
                                                    ['id' => 2, 'nama_kelas' => 'X IPA 2', 'jurusan' => 'IPA'],
                                                    ['id' => 3, 'nama_kelas' => 'X IPS 1', 'jurusan' => 'IPS'],
                                                    ['id' => 4, 'nama_kelas' => 'XI IPA 1', 'jurusan' => 'IPA'],
                                                    ['id' => 5, 'nama_kelas' => 'XI IPS 1', 'jurusan' => 'IPS'],
                                                    ['id' => 6, 'nama_kelas' => 'XII IPA 1', 'jurusan' => 'IPA'],
                                                ];
                                            @endphp

                                            @foreach($kelasList as $kelas)
                                            <option value="{{ $kelas['id'] }}" {{ old('id_kelas') == $kelas['id'] ? 'selected' : '' }}>
                                                {{ $kelas['nama_kelas'] }} - {{ $kelas['jurusan'] }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Pilih kelas tempat siswa ditempatkan
                                    </p>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-venus-mars mr-2 text-blue-500"></i>
                                            Jenis Kelamin <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <label class="relative flex items-center p-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 transition duration-150">
                                            <input
                                                type="radio"
                                                name="jenis_kelamin"
                                                value="L"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                                                {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}
                                                required
                                            >
                                            <div class="ml-3 flex items-center">
                                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center mr-2">
                                                    <i class="fas fa-mars text-blue-600"></i>
                                                </div>
                                                <span class="text-sm font-medium text-gray-700">
                                                    Laki-laki
                                                </span>
                                            </div>
                                        </label>

                                        <label class="relative flex items-center p-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 transition duration-150">
                                            <input
                                                type="radio"
                                                name="jenis_kelamin"
                                                value="P"
                                                class="h-4 w-4 text-pink-600 focus:ring-pink-500 border-gray-300"
                                                {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}
                                                required
                                            >
                                            <div class="ml-3 flex items-center">
                                                <div class="h-8 w-8 rounded-full bg-pink-100 flex items-center justify-center mr-2">
                                                    <i class="fas fa-venus text-pink-600"></i>
                                                </div>
                                                <span class="text-sm font-medium text-gray-700">
                                                    Perempuan
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="md:col-span-2">
                                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                                            Alamat Lengkap <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute top-3 left-3 pointer-events-none">
                                            <i class="fas fa-home text-gray-400"></i>
                                        </div>
                                        <textarea
                                            id="alamat"
                                            name="alamat"
                                            rows="3"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Contoh: Jl. Merdeka No. 123, Kec. Kota Baru, Kota Bandung"
                                            required
                                        >{{ old('alamat') }}</textarea>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Masukkan alamat lengkap tempat tinggal siswa
                                    </p>
                                </div>

                                <!-- No Telepon -->
                                <div class="md:col-span-2">
                                    <label for="no_telephone" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            <i class="fas fa-phone mr-2 text-blue-500"></i>
                                            Nomor Telepon/HP <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-mobile-alt text-gray-400"></i>
                                        </div>
                                        <input
                                            type="text"
                                            id="no_telephone"
                                            name="no_telephone"
                                            value="{{ old('no_telephone') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 form-input transition duration-150 ease-in-out"
                                            placeholder="Contoh: 081234567890"
                                            required
                                        >
                                    </div>
                                    <div class="mt-2 flex items-start text-xs text-gray-500">
                                        <i class="fas fa-lightbulb mr-1.5 text-yellow-500 mt-0.5"></i>
                                        <span>Pastikan nomor telepon aktif dan dapat dihubungi</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Tambahan -->
                            <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle text-blue-500 text-lg mt-1"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-blue-800">
                                            Informasi Penting
                                        </h3>
                                        <ul class="mt-2 text-sm text-blue-700 space-y-1">
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>Pastikan semua data yang dimasukkan sudah benar sebelum disimpan</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>NIS harus unik dan belum terdaftar dalam sistem</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                                                <span>Nomor telepon akan digunakan untuk keperluan komunikasi penting</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 pt-8 border-t border-gray-200 mt-8">
                                <a href="{{ route('siswa.index') }}"
                                   class="inline-flex justify-center items-center px-5 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali ke Data Siswa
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
                                        Simpan Data Siswa
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="bg-white rounded-xl shadow p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-users text-blue-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Total Siswa</h3>
                                    <p class="text-2xl font-bold text-gray-900">1,245</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-lg bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-mars text-green-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Siswa Laki-laki</h3>
                                    <p class="text-2xl font-bold text-gray-900">645</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 rounded-lg bg-pink-100 flex items-center justify-center">
                                    <i class="fas fa-venus text-pink-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Siswa Perempuan</h3>
                                    <p class="text-2xl font-bold text-gray-900">600</p>
                                </div>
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
                    &copy; 2023 SiswaManager. Dilindungi Hak Cipta.
                </p>
                <p class="text-gray-500 text-xs mt-2">
                    Sistem Manajemen Data Siswa v1.0.0
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Format phone number as user types
        const phoneInput = document.getElementById('no_telephone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 3 && value.length <= 7) {
                    value = value.replace(/(\d{3})(\d+)/, '$1-$2');
                } else if (value.length > 7 && value.length <= 11) {
                    value = value.replace(/(\d{3})(\d{4})(\d+)/, '$1-$2-$3');
                } else if (value.length > 11) {
                    value = value.replace(/(\d{3})(\d{4})(\d{4})/, '$1-$2-$3');
                }
                e.target.value = value;
            });
        }

        // Auto-capitalize name
        const nameInput = document.getElementById('nama');
        if (nameInput) {
            nameInput.addEventListener('input', function(e) {
                let words = e.target.value.split(' ');
                for (let i = 0; i < words.length; i++) {
                    if (words[i].length > 0) {
                        words[i] = words[i][0].toUpperCase() + words[i].substring(1).toLowerCase();
                    }
                }
                e.target.value = words.join(' ');
            });
        }

        // Form validation and confirmation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Basic validation
                const nis = document.getElementById('nis').value.trim();
                const nama = document.getElementById('nama').value.trim();
                const kelas = document.getElementById('id_kelas').value;
                const jenisKelamin = document.querySelector('input[name="jenis_kelamin"]:checked');
                const alamat = document.getElementById('alamat').value.trim();
                const telepon = document.getElementById('no_telephone').value.trim();

                // Validation checks
                if (!nis || !nama || !kelas || !jenisKelamin || !alamat || !telepon) {
                    e.preventDefault();
                    alert('Harap lengkapi semua bidang yang wajib diisi!');
                    return false;
                }

                // NIS validation (numbers only)
                if (!/^\d+$/.test(nis.replace(/\D/g, ''))) {
                    e.preventDefault();
                    alert('NIS hanya boleh berisi angka!');
                    document.getElementById('nis').focus();
                    return false;
                }

                // Phone number validation
                const phoneDigits = telepon.replace(/\D/g, '');
                if (phoneDigits.length < 10 || phoneDigits.length > 13) {
                    e.preventDefault();
                    alert('Nomor telepon harus antara 10-13 digit!');
                    document.getElementById('no_telephone').focus();
                    return false;
                }

                // Confirmation dialog
                const confirmation = confirm(`Apakah Anda yakin ingin menambahkan siswa "${nama}" dengan NIS "${nis}"?`);
                if (!confirmation) {
                    e.preventDefault();
                    return false;
                }
            });
        }

        // Reset form with confirmation
        const resetButton = document.querySelector('button[type="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin ingin mengosongkan semua data yang telah diisi?')) {
                    e.preventDefault();
                }
            });
        }

        // Real-time NIS validation
        const nisInput = document.getElementById('nis');
        if (nisInput) {
            nisInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !/^\d+$/.test(value)) {
                    this.classList.add('border-red-500');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'text-red-500 text-xs mt-1';
                    errorDiv.textContent = 'NIS hanya boleh berisi angka';

                    // Remove existing error
                    const existingError = this.parentElement.nextElementSibling;
                    if (existingError && existingError.classList.contains('text-red-500')) {
                        existingError.remove();
                    }

                    this.parentElement.after(errorDiv);
                } else {
                    this.classList.remove('border-red-500');
                    const existingError = this.parentElement.nextElementSibling;
                    if (existingError && existingError.classList.contains('text-red-500')) {
                        existingError.remove();
                    }
                }
            });
        }
    </script>
</body>
</html>
