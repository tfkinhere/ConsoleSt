// Mengatur interaksi sederhana pada UI
document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menuBtn');

    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            // Logika interaksi menu (contoh: toggle drawer / alert)
            alert('Menu ditonjolkan! Fitur navigasi tambahan dapat dipasangkan di sini.');
        });
    }

    // Efek interaktif opsional saat kartu disorot (hover)
    const cards = document.querySelectorAll('section > div');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-2px)';
            card.style.transition = 'all 0.3s ease';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0px)';
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const typeFilter = document.getElementById('typeFilter');
    const priceSlider = document.getElementById('priceSlider');
    const priceLabel = document.getElementById('priceLabel');
    const roomCards = document.querySelectorAll('.room-card');
    const roomCount = document.getElementById('roomCount');

    function filterRooms() {
        const searchText = searchInput.value.toLowerCase();
        const selectedType = typeFilter.value;
        const maxPrice = parseInt(priceSlider.value);
        let visibleCount = 0;

        roomCards.forEach(card => {
            const title = card.querySelector('.room-title').textContent.toLowerCase();
            const type = card.getAttribute('data-type');
            const price = parseInt(card.getAttribute('data-price'));

            // Kondisi filter pencarian, tipe, dan harga maksimal
            const matchesSearch = title.includes(searchText);
            const matchesType = (selectedType === 'all' || type === selectedType);
            const matchesPrice = (price <= maxPrice);

            if (matchesSearch && matchesType && matchesPrice) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Update total ruangan yang ditemukan
        roomCount.textContent = visibleCount;
    }

    // Event Listener saat input diubah oleh user
    if (searchInput && typeFilter && priceSlider) {
        searchInput.addEventListener('input', filterRooms);
        typeFilter.addEventListener('change', filterRooms);
        
        priceSlider.addEventListener('input', (e) => {
            priceLabel.textContent = `$${e.target.value}`;
            filterRooms();
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    // ---- KODE SEBELUMNYA (Filter dll) TETAP ADA DI SINI ---- //

    // Fitur Media Tabs (Untuk Halaman Room Details)
    const mediaBtns = document.querySelectorAll('.media-btn');
    
    if (mediaBtns.length > 0) {
        mediaBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Hapus state aktif dari semua tombol
                mediaBtns.forEach(b => {
                    b.classList.remove('bg-[#00df89]', 'text-[#050a12]', 'active-media');
                    b.classList.add('bg-[#0b1322]/50', 'text-gray-400', 'border', 'border-slate-800/70');
                });

                // Tambahkan state aktif ke tombol yang diklik
                this.classList.remove('bg-[#0b1322]/50', 'text-gray-400', 'border', 'border-slate-800/70');
                this.classList.add('bg-[#00df89]', 'text-[#050a12]', 'active-media');
                
                // Disini kamu bisa menambahkan logika pergantian gambar/viewer 3D
                // document.getElementById('mainImage').src = "link-gambar-baru.jpg";
            });
        });
    }

    // Fitur Tombol Reserve
    const reserveBtn = document.getElementById('reserveBtn');
    if (reserveBtn) {
        reserveBtn.addEventListener('click', () => {
            alert('Proses reservasi dimulai! Akan dialihkan ke halaman pembayaran...');
        });
    }
});