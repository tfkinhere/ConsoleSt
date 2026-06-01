document.addEventListener("DOMContentLoaded", function () {

    // --- FITUR SEARCH FILTER JAVASCRIPT ---
    const searchInput = document.getElementById("searchRoom");
    const tableRows = document.querySelectorAll("#roomsTable tbody tr");

    if (searchInput) {
        searchInput.addEventListener("keyup", function (e) {
            const keyword = e.target.value.toLowerCase();


            tableRows.forEach(row => {
                // Lewati baris jika itu teks "Belum ada data"
                if (row.querySelector(".empty-row")) return;

                // Mengambil text dari kolom Nama Ruangan (index ke-2) dan Tipe (index ke-3)
                const roomName = row.cells[2].textContent.toLowerCase();
                const roomType = row.cells[3].textContent.toLowerCase();

                if (roomName.includes(keyword) || roomType.includes(keyword)) {
                    row.style.display = ""; // Tampilkan baris
                } else {
                    row.style.display = "none"; // Sembunyikan baris
                }
            });
        });
    }

    // --- FITUR INTERAKSI JAVASCRIPT LAINNYA ---
    const btnTambah = document.getElementById("btnTambahRuangan");
    if (btnTambah) {
        btnTambah.addEventListener("click", function () {
            alert("Fitur Form Tambah Ruangan akan terbuka (bisa dihubungkan ke modal / route baru)!");
        });
    }

    /**
 * Fungsi untuk membuka modal Edit dan mengisi data otomatis.
 * Menerima parameter berupa object data ruangan (room).
 */
function openEditModal(room) {
    // Mengubah action form sesuai dengan ID ruangan yang diklik
    document.getElementById('formEditRuangan').action = '/admin/rooms/' + room.id;
    
    // Memasukkan data ke dalam input
    document.getElementById('edit_name').value = room.name;
    document.getElementById('edit_type').value = room.type;
    document.getElementById('edit_capacity').value = room.capacity;
    document.getElementById('edit_price').value = room.price;
    
    // Menampilkan Modal dengan menambahkan class 'active'
    document.getElementById('modalEdit').classList.add('active');
}

/**
 * Fungsi untuk menutup modal Edit.
 */
function closeEditModal() {
    // Menyembunyikan Modal dengan menghapus class 'active'
    document.getElementById('modalEdit').classList.remove('active');
}
});