<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Ruangan - KONSERF</title>
    <link rel="stylesheet" href="{{ asset('css/admin-rooms.css') }}">
</head>


<body>

    <aside class="sidebar">
        <div class="sidebar-header">KON<span>SERF</span></div>
        <nav class="sidebar-nav">
    <a href="{{ route('admin.dashboard') }}" class="nav-item">Dashboard</a>
    
    <a href="{{ route('admin.rooms.index') }}" class="nav-item active">Manajemen Ruangan</a>
    
<a href="{{ route('admin.bookings.index') }}" class="nav-item">Daftar Booking</a>
</nav>
        <div class="sidebar-footer">
            <div class="avatar">SA</div>
            <span class="role-text">Super Admin</span>
        </div>
    </aside>

    <main class="main-content">
        <div class="content-header">
            <div>
                <h1 class="page-title">Manajemen Ruangan</h1>
                <p class="page-subtitle">Kelola daftar, harga, dan status ketersediaan ruangan konsol.</p>
            </div>
            <button class="btn-add" id="btnTambahRuangan">
            <span>+</span> Tambah Ruangan
            </button>
        </div>

        <div class="filter-section">
            <input type="text" id="searchRoom" placeholder="Cari nama ruangan atau tipe...">
        </div>

        <div class="table-container">
            <table class="data-table" id="roomsTable">
                <thead>
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama Ruangan</th>
        <th>Tipe</th>
        <th>Kapasitas</th>
        <th>Harga / Jam</th>
        <th>Status</th>
        <th>Ubah</th> <th>Aksi</th>
    </tr>
</thead>
<tbody>
    @foreach($rooms as $index => $room)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            <img src="{{ asset($room->image_url) }}" alt="{{ $room->name }}" class="room-thumbnail">
        </td>
        <td class="font-bold">{{ $room->name }}</td>
        <td class="capitalize">{{ $room->type }}</td>
        <td>👥 {{ $room->capacity }} Orang</td>
        <td class="text-[#00df89] font-bold">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
        
        <td>
            @if($room->is_available)
                <span class="badge badge-available">AVAILABLE</span>
            @else
                <span class="badge badge-full">FULL</span>
            @endif
        </td>

        <td>
            <form action="{{ route('admin.rooms.toggle_status', $room->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="toggle-switch {{ $room->is_available ? 'on' : 'off' }}" title="Ubah Status">
                    <div class="toggle-circle"></div>
                </button>
            </form>
        </td>

        <td>
            <div class="action-buttons flex gap-2">
            <button type="button" class="btn-action btn-edit" onclick='openEditModal(@json($room))' title="Edit Ruangan">📝</button>                
                <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete" title="Hapus Ruangan">🗑️</button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</tbody>
            </table>
        </div>
        @if(session('success'))
            <div class="alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div id="modalTambah" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Tambah Ruangan Baru</h2>
                    <button class="close-modal">&times;</button>
                </div>
                
                <form action="{{ route('admin.rooms.store') }}" method="POST">
                    @csrf <div class="form-group">
                        <label>Nama Ruangan</label>
                        <input type="text" name="name" placeholder="Misal: VIP Room PS5" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipe</label>
                            <select name="type" required>
                                <option value="vip">VIP</option>
                                <option value="reguler">Reguler</option>
                                <option value="lounge">Lounge</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Kapasitas (Orang)</label>
                            <input type="number" name="capacity" placeholder="Misal: 4" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Harga per Jam (Rp)</label>
                        <input type="number" name="price" placeholder="Misal: 25000" required>
                    </div>

                    <div class="form-group">
                        <label>Link Foto (URL Unsplash/Lainnya)</label>
                        <input type="url" name="image_url" placeholder="https://..." required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Ruangan</label>
                        <textarea name="description" rows="3" placeholder="Fasilitas ruangan..." required></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel close-modal-btn">Batal</button>
                        <button type="submit" class="btn-submit">Simpan Ruangan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // FITUR PENCARIAN
        const searchInput = document.getElementById("searchRoom");
        const tableRows = document.querySelectorAll("#roomsTable tbody tr");

        if (searchInput) {
            searchInput.addEventListener("keyup", function (e) {
                const keyword = e.target.value.toLowerCase();
                tableRows.forEach(row => {
                    if (row.querySelector(".empty-row")) return;
                    const roomName = row.cells[2].textContent.toLowerCase();
                    const roomType = row.cells[3].textContent.toLowerCase();
                    if (roomName.includes(keyword) || roomType.includes(keyword)) {
                        row.style.display = ""; 
                    } else {
                        row.style.display = "none"; 
                    }
                });
            });
        }

        // FITUR POP-UP MODAL TAMBAH RUANGAN
        const modal = document.getElementById("modalTambah");
        const btnTambah = document.getElementById("btnTambahRuangan");
        const closeBtns = document.querySelectorAll(".close-modal, .close-modal-btn");

        // Buka Modal saat tombol diklik
        if (btnTambah && modal) {
            btnTambah.addEventListener("click", function () {
                modal.classList.add("active");
            });
        } else {
            console.log("Tombol atau Modal tidak ditemukan!"); // Untuk ngecek error di console
        }

        // Tutup Modal
        closeBtns.forEach(btn => {
            btn.addEventListener("click", function () {
                modal.classList.remove("active");
            });
        });

        // Tutup saat klik di luar modal
        window.addEventListener("click", function (e) {
            if (e.target === modal) {
                modal.classList.remove("active");
            }
        });
    });
</script>

<div id="modalEdit" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Ruangan</h2>
            <button type="button" class="close-modal" onclick="closeEditModal()">&times;</button>
        </div>
        
        <form id="formEditRuangan" method="POST">
            @csrf
            @method('PUT') 
            
            <div class="form-group mb-4">
                <label class="text-sm text-gray-400">Nama Ruangan</label>
                <input type="text" id="edit_name" name="name" class="w-full bg-[#050a12] border border-slate-700 rounded-lg p-2.5 text-white" required>
            </div>

            <div class="flex gap-4 mb-4">
                <div class="w-1/2">
                    <label class="text-sm text-gray-400">Tipe</label>
                    <select id="edit_type" name="type" class="w-full bg-[#050a12] border border-slate-700 rounded-lg p-2.5 text-white" required>
                        <option value="reguler">Reguler</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div class="w-1/2">
                    <label class="text-sm text-gray-400">Kapasitas</label>
                    <input type="number" id="edit_capacity" name="capacity" class="w-full bg-[#050a12] border border-slate-700 rounded-lg p-2.5 text-white" required>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="text-sm text-gray-400">Harga per Jam (Rp)</label>
                <input type="number" id="edit_price" name="price" class="w-full bg-[#050a12] border border-slate-700 rounded-lg p-2.5 text-white" required>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-400 hover:text-white">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#00df89] text-[#050a12] font-bold rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>