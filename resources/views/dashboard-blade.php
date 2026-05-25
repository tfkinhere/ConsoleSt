<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manajemen Ruangan</title>
    <!-- Memanggil Tailwind CSS via CDN untuk testing, di Laravel biasanya sudah ter-compile via Vite -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal flex h-screen">

    <!-- Sidebar (Opsional, untuk navigasi Admin) -->
    <div class="w-64 bg-gray-800 shadow-xl hidden md:flex flex-col">
        <div class="p-6 text-white text-2xl font-bold border-b border-gray-700">
            Admin Panel
        </div>
        <nav class="p-4 space-y-2 flex-1">
            <a href="#" class="block p-3 rounded bg-blue-600 text-white font-semibold">Manajemen Ruangan</a>
            <a href="#" class="block p-3 rounded text-gray-300 hover:bg-gray-700 hover:text-white">Pengguna</a>
            <a href="#" class="block p-3 rounded text-gray-300 hover:bg-gray-700 hover:text-white">Pengaturan</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        
        <!-- Topbar -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Dashboard Manajemen Ruangan</h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Halo, Admin</span>
                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow">Logout</button>
            </div>
        </header>

        <!-- Content Area -->
        <main class="p-6">
            
            <!-- Statistik Ketersediaan Ruangan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Total Ruangan</h3>
                    <p class="text-3xl font-bold text-gray-800">24</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Ruangan Tersedia</h3>
                    <p class="text-3xl font-bold text-green-600">18</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Ruangan Terpakai</h3>
                    <p class="text-3xl font-bold text-red-600">6</p>
                </div>
            </div>

            <!-- Tabel Daftar Ruangan -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Daftar Ketersediaan Ruangan</h3>
                    <!-- Fitur: Tambah Ruangan -->
                    <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded flex items-center shadow">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Ruangan
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap">
                        <thead class="bg-gray-50 text-gray-600 font-semibold text-left">
                            <tr>
                                <th class="p-4 border-b">ID</th>
                                <th class="p-4 border-b">Nama Ruangan</th>
                                <th class="p-4 border-b">Kapasitas</th>
                                <th class="p-4 border-b">Status</th>
                                <th class="p-4 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <!-- Contoh Baris 1 -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 border-b">R-001</td>
                                <td class="p-4 border-b font-medium text-gray-900">Ruang Meeting A</td>
                                <td class="p-4 border-b">20 Orang</td>
                                <td class="p-4 border-b">
                                    <!-- Fitur: Melihat Ketersediaan (Tersedia) -->
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Tersedia</span>
                                </td>
                                <td class="p-4 border-b text-center space-x-2">
                                    <!-- Fitur: Edit/Kurang Ruangan -->
                                    <button class="bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-3 rounded text-sm font-semibold">Edit</button>
                                    <!-- Fitur: Hapus Ruangan -->
                                    <button class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm font-semibold">Hapus</button>
                                </td>
                            </tr>

                            <!-- Contoh Baris 2 -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 border-b">R-002</td>
                                <td class="p-4 border-b font-medium text-gray-900">Ruang Konferensi Utama</td>
                                <td class="p-4 border-b">100 Orang</td>
                                <td class="p-4 border-b">
                                    <!-- Fitur: Melihat Ketersediaan (Terpakai) -->
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Dipakai</span>
                                </td>
                                <td class="p-4 border-b text-center space-x-2">
                                    <button class="bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-3 rounded text-sm font-semibold">Edit</button>
                                    <button class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm font-semibold">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t text-gray-500 text-sm">
                    Menampilkan 2 dari 24 ruangan
                </div>
            </div>

        </main>
    </div>
</body>
</html>