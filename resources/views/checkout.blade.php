<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Reservation - {{ $room->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-white min-h-full font-sans antialiased">

    <header class="sticky top-0 z-50 w-full bg-[#050a12]/90 backdrop-blur-md border-b border-slate-900/60">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="font-bold text-xl tracking-wider text-[#00df89]">KONSERF</span>
            </div>
            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('rooms.index') }}" class="text-gray-400 hover:text-white transition-colors">Rooms</a>
                <span class="text-gray-600">|</span>
                <button class="bg-[#00df89] text-[#050a12] px-4 py-1.5 rounded-lg font-bold text-xs">
                    Login
                </button>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 pt-12 pb-24">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold tracking-tight text-white mb-2">Complete Your Reservation</h1>
            <p class="text-gray-400 text-sm">You're booking: <span class="text-[#0ea5e9] font-medium">{{ $room->name }}</span></p>
        </div>

        <form action="#" method="POST" class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-8 items-start">

        <form action="{{ route('room.checkout.process', $room->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-8 items-start">
            @csrf
            
            <div class="bg-[#0b1322] border border-slate-900 rounded-2xl p-8 shadow-xl">
                
                <div class="mb-8">
                    <h2 class="text-base font-bold text-white mb-5">Guest Information</h2>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wider">Full Name *</label>
                        <input type="text" name="full_name" required placeholder="Enter your full name" 
                            class="w-full bg-[#050a12] border border-slate-800 focus:border-[#0ea5e9] focus:ring-1 focus:ring-[#0ea5e9] rounded-xl px-4 py-3 text-sm text-white outline-none transition-all placeholder-gray-600">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wider">Email Address *</label>
                            <input type="email" name="email" required placeholder="your@email.com" 
                                class="w-full bg-[#050a12] border border-slate-800 focus:border-[#0ea5e9] rounded-xl px-4 py-3 text-sm text-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wider">Phone Number *</label>
                            <input type="text" name="phone" required placeholder="+62 8xx xxxx" 
                                class="w-full bg-[#050a12] border border-slate-800 focus:border-[#0ea5e9] rounded-xl px-4 py-3 text-sm text-white outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-800/60">
                    <h2 class="text-base font-bold text-white mb-5">Reservation Details</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wider">Start Time *</label>
                            <input type="datetime-local" id="start_time" name="start_time" required 
                                class="w-full bg-[#050a12] border border-slate-800 focus:border-[#0ea5e9] rounded-xl px-4 py-3 text-sm text-gray-200 outline-none [color-scheme:dark]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wider">Duration (Hours) *</label>
                            <input type="number" id="duration_hours" name="duration_hours" required min="1" value="1" placeholder="e.g. 3"
                                class="w-full bg-[#050a12] border border-slate-800 focus:border-[#0ea5e9] rounded-xl px-4 py-3 text-sm text-white outline-none transition-all placeholder-gray-600">
                        </div>
                    </div>

                    
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-[#0284c7] to-[#0ea5e9] text-white font-bold py-4 rounded-xl text-sm transition-all shadow-[0_4px_20px_rgba(14,165,233,0.25)] mt-6">
                    Proceed to Payment →
                </button>
            </div>

            <div class="bg-[#0b1322] border border-slate-900 rounded-2xl p-6 shadow-xl lg:sticky lg:top-24">
                <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider">Booking Summary</h3>
                
                <div class="w-full h-40 rounded-xl overflow-hidden border border-slate-800 mb-4">
                    <img src="{{ $room->image_url ?? 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                </div>

                <div class="mb-5">
                    <h4 class="font-bold text-white text-base">{{ $room->name }}</h4>
                    <p class="text-xs text-gray-500 capitalize">{{ $room->type ?? 'Premium Space' }}</p>
                </div>

                <div class="space-y-3 text-sm border-b border-slate-800 pb-4 mb-4">
                    <div class="flex justify-between text-gray-400">
                        <span>Price per hour</span>
                        <span class="text-white font-medium">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span id="hours_label">Duration</span>
                        <span class="text-white font-medium" id="hours_count">1 jam</span>
                    </div>
                    <div class="flex justify-between text-gray-400 pt-1">
                        <span>Deposit (Due Now)</span>
                        <span class="text-[#0ea5e9] font-bold" id="deposit_price">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <span class="font-bold text-white text-sm uppercase tracking-wider">Total Due Now</span>
                    <span class="text-2xl font-extrabold text-white" id="total_price_display">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const durationInput = document.getElementById('duration_hours');
            const hoursLabel = document.getElementById('hours_label');
            const hoursCount = document.getElementById('hours_count');
            const totalPriceDisplay = document.getElementById('total_price_display');
            const depositPrice = document.getElementById('deposit_price');

            // Ambil data harga dasar rupiah dari Laravel
            const pricePerHour = {{ $room->price }};

            // Fungsi pembentuk format rupiah lokal Indonesia (titik sebagai ribuan)
            function formatRupiah(angka) {
                return 'Rp' + angka.toLocaleString('id-ID');
            }

            function calculatePrice() {
                // Ambil nilai angka jam yang diketik, pastikan minimal bernilai 1
                let totalHours = parseInt(durationInput.value);
                
                if (isNaN(totalHours) || totalHours < 1) {
                    totalHours = 1;
                }

                // Update teks ringkasan durasi
                hoursLabel.innerText = `Price for ${totalHours} hour${totalHours > 1 ? 's' : ''}`;
                hoursCount.innerText = `${totalHours} jam`;

                // Hitung total perkalian matematika
                const finalCost = pricePerHour * totalHours;
                
                // Tempel ke komponen teks UI
                totalPriceDisplay.innerText = formatRupiah(finalCost);
                depositPrice.innerText = formatRupiah(finalCost);
            }

            // Jalankan fungsi hitung otomatis setiap kali user mengetik atau mengubah angka jam
            durationInput.addEventListener('input', calculatePrice);
            durationInput.addEventListener('change', calculatePrice);

            // Inisialisasi awal saat halaman pertama kali dibuka
            calculatePrice();
        });
    </script>
</body>
</html>