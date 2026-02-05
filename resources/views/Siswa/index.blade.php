<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - SiswaManager</title>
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

        .table-row-hover:hover {
            background-color: #f7fafc;
            transform: translateY(-2px);
            transition: all 0.2s ease;
        }

        .avatar-initials {
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            text-transform: uppercase;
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
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white bg-opacity-20">
                        <i class="fas fa-user-graduate text-white text-lg"></i>
                    </div>
                    <span class="text-white text-xl font-bold tracking-tight">SiswaManager</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('siswa.index') }}" class="text-white bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-list mr-2"></i>Data Siswa
                    </a>
                    <a href="{{ route('siswa.create') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Siswa
                    </a>
                    <a href="{{ route('kelas.index') }}" class="text-gray-200 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out flex items-center">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>Data Kelas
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
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-blue-600 md:ml-2">
                                Data Siswa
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
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Data Siswa</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Kelola data siswa di sekolah Anda
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-3">
                    <a href="{{ route('siswa.create') }}" class="inline-flex items-center px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-lg font-medium text-white shadow-sm hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                        <i class="fas fa-user-plus mr-2"></i>
                        Tambah Siswa
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ count($data) }}</dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                                <i class="fas fa-mars text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 truncate">Laki-laki</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900">
                                    {{ $data->where('jenis_kelamin', 'L')->count() }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-pink-100 rounded-lg p-3">
                                <i class="fas fa-venus text-pink-600 text-xl"></i>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 truncate">Perempuan</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900">
                                    {{ $data->where('jenis_kelamin', 'P')->count() }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                                <i class="fas fa-school text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-5">
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Kelas</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900">
                                    {{ $data->pluck('id_kelas')->unique()->count() }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="bg-white rounded-xl shadow mb-6 p-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input
                                type="text"
                                id="searchInput"
                                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Cari siswa berdasarkan nama, NIS, atau alamat..."
                            >
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <select id="genderFilter" class="block w-full md:w-auto pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <button id="resetFilters" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-150">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white shadow overflow-hidden rounded-xl">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Siswa</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan {{ count($data) }} siswa
                    </p>
                </div>

                @if(count($data) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="studentsTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Siswa
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    NIS
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jenis Kelamin
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Telepon
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($data as $index => $dt)
                            <tr class="table-row-hover" data-gender="{{ $dt->jenis_kelamin }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $index + 1 }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 avatar-initials text-white">
                                            @php
                                                $initials = '';
                                                $nameParts = explode(' ', $dt->nama);
                                                foreach($nameParts as $part) {
                                                    $initials .= strtoupper(substr($part, 0, 1));
                                                    if(strlen($initials) >= 2) break;
                                                }
                                            @endphp
                                            {{ $initials }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $dt->nama }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                @if(isset($dt->kelas) && $dt->kelas)
                                                    {{ $dt->kelas->nama_kelas ?? 'Belum ada kelas' }}
                                                @else
                                                    Belum ada kelas
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-mono">
                                        {{ $dt->nis }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $dt->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                        <i class="fas {{ $dt->jenis_kelamin == 'L' ? 'fa-mars' : 'fa-venus' }} mr-1.5"></i>
                                        {{ $dt->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs truncate">
                                        {{ $dt->alamat }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $dt->no_telephone }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('siswa.edit', $dt->id) }}"
                                           class="inline-flex items-center px-3 py-2 border border-yellow-400 rounded-md shadow-sm text-sm font-medium text-yellow-700 bg-yellow-50 hover:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition duration-150">
                                            <i class="fas fa-edit mr-1.5 text-yellow-600"></i>
                                            Edit
                                        </a>

                                        <button
                                            onclick="showDeleteModal('{{ $dt->id }}', '{{ $dt->nama }}')"
                                            class="inline-flex items-center px-3 py-2 border border-red-400 rounded-md shadow-sm text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                                            <i class="fas fa-trash-alt mr-1.5 text-red-600"></i>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">{{ count($data) }}</span> dari <span class="font-medium">{{ count($data) }}</span> siswa
                        </div>
                        <div class="flex-1 flex justify-end">
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Previous</span>
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                                <a href="#" aria-current="page" class="z-10 bg-blue-50 border-blue-500 text-blue-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                    1
                                </a>
                                <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>

                @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <i class="fas fa-user-graduate text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data siswa</h3>
                    <p class="text-gray-500 mb-6">Mulai dengan menambahkan siswa pertama Anda</p>
                    <a href="{{ route('siswa.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-md font-medium text-white shadow-sm hover:from-blue-700 hover:to-indigo-700">
                        <i class="fas fa-user-plus mr-2"></i>
                        Tambah Siswa Pertama
                    </a>
                </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-download mr-2 text-blue-600"></i>
                        Export Data
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Ekspor data siswa ke format Excel atau PDF
                    </p>
                    <div class="flex space-x-3">
                        <button class="px-3 py-2 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600 transition duration-150">
                            <i class="fas fa-file-excel mr-1"></i> Excel
                        </button>
                        <button class="px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600 transition duration-150">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </button>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-5 border border-green-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-green-600"></i>
                        Statistik
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Lihat analisis dan statistik data siswa
                    </p>
                    <a href="#" class="inline-flex items-center px-3 py-2 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600 transition duration-150">
                        <i class="fas fa-chart-line mr-1"></i> Lihat Statistik
                    </a>
                </div>

                <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-5 border border-purple-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-cog mr-2 text-purple-600"></i>
                        Pengaturan
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Kelola pengaturan sistem dan konfigurasi
                    </p>
                    <a href="#" class="inline-flex items-center px-3 py-2 bg-purple-500 text-white rounded-lg text-sm hover:bg-purple-600 transition duration-150">
                        <i class="fas fa-sliders-h mr-1"></i> Pengaturan
                    </a>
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

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Hapus Data Siswa
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500" id="deleteMessage">
                                    Apakah Anda yakin ingin menghapus data siswa ini? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form id="deleteForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Hapus
                        </button>
                    </form>
                    <button
                        data-action="{{ route('siswa.destroy', $dt->id) }}"
                        onclick="showDeleteModal(this, '{{ $dt->nama }}')"
                        class="inline-flex items-center px-3 py-2 border border-red-400 rounded-md">
                        Hapus
                    </button>

                </div>
            </div>
        </div>
    </div>

    <!-- Success Notification -->
    @if(session('success'))
    <div class="fixed bottom-4 right-4 z-50">
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-lg max-w-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const notification = document.querySelector('.fixed.bottom-4.right-4');
            if (notification) notification.style.display = 'none';
        }, 5000);
    </script>
    @endif

    <!-- JavaScript -->
    <script>
        // Delete modal functions
function showDeleteModal(button, name) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const message = document.getElementById('deleteMessage');

    form.action = button.getAttribute('data-action');
    message.textContent = `Apakah Anda yakin ingin menghapus data siswa "${name}"? Tindakan ini tidak dapat dibatalkan.`;

    modal.classList.remove('hidden');
}


        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const genderFilter = document.getElementById('genderFilter');
        const resetFilters = document.getElementById('resetFilters');
        const tableRows = document.querySelectorAll('#studentsTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const gender = genderFilter.value;

            tableRows.forEach(row => {
                const rowGender = row.getAttribute('data-gender');
                const rowText = row.textContent.toLowerCase();

                const matchesSearch = searchTerm === '' || rowText.includes(searchTerm);
                const matchesGender = gender === '' || rowGender === gender;

                if (matchesSearch && matchesGender) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterTable);
        }

        if (genderFilter) {
            genderFilter.addEventListener('change', filterTable);
        }

        if (resetFilters) {
            resetFilters.addEventListener('click', () => {
                searchInput.value = '';
                genderFilter.value = '';
                filterTable();
            });
        }

        // Initialize table filtering
        document.addEventListener('DOMContentLoaded', () => {
            filterTable();

            // Close modal when clicking outside
            const modal = document.getElementById('deleteModal');
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        closeDeleteModal();
                    }
                });
            }
        });

        // Format phone numbers in table
        document.querySelectorAll('td:nth-child(6) .text-sm').forEach(cell => {
            const phone = cell.textContent.trim();
            const digits = phone.replace(/\D/g, '');

            if (digits.length === 12) {
                cell.textContent = phone.replace(/(\d{3})(\d{4})(\d{4})/, '$1-$2-$3');
            } else if (digits.length === 11) {
                cell.textContent = phone.replace(/(\d{3})(\d{4})(\d{4})/, '$1-$2-$3');
            }
        });
    </script>
</body>
</html>
