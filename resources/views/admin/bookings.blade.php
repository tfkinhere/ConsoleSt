<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Booking - KONSERF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glow-bg::after {
            content: ""; position: absolute; width: 600px; height: 600px;
            top: -10%; right: -10%;
            background: radial-gradient(circle, rgba(0, 223, 137, 0.04) 0%, rgba(5, 10, 18, 0) 70%);
            z-index: -1; pointer-events: none;
        }
        /* Custom Scrollbar untuk tabel */
        .table-scroll::-webkit-scrollbar { height: 8px; }
        .table-scroll::-webkit-scrollbar-track { background: #0b1322; }
        .table-scroll::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
    </style>
</head>
<body class="bg-[#050a12] text-white h-screen flex overflow-hidden glow-bg font-sans antialiased">

    <aside class="w-64 bg-[#050a12]/80 backdrop-blur-md border-r border-slate-800 flex flex-col z-10">
        <div class="p-8">
            <h1 class="text-2xl font-bold tracking-widest">KON<span class="text-[#00df89]">SERF</span></h1>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-gray-400 rounded-xl hover:text-white hover:bg-white/5 transition-all">
                Dashboard
            </a>
            <a href="{{ route('admin.rooms.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-gray-400 rounded-xl hover:text-white hover:bg-white/5 transition-all">
                Manajemen Ruangan
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-[#00df89] bg-[#00df89]/10 border border-[#00df89]/20 rounded-xl shadow-[0_0_15px_rgba(0,223,137,0.05)]">
                Daftar Booking
            </a>
        </nav>
        <div class="p-6 border-t border-slate-800 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-[#00df89] text-[#050a12] flex items-center justify-center font-bold">SA</div>
            <div>
                <p class="text-sm font-bold text-white">Super Admin</p>
<a href="/logout" class="text-xs text-red-400 hover:text-red-300">Keluar</a>
            </div>
        </div>
    </aside>

    <main class="flex-1 p-8 lg:p-10 overflow-y-auto relative z-10">
        
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-white mb-2">Riwayat Pesanan</h2>
                <p class="text-gray-400 text-sm">Pantau daftar penyewaan ruangan, durasi, dan status pembayaran.</p>
            </div>
            <div class="bg-[#0b1322] border border-slate-800 rounded-lg p-1 flex">
                <button class="px-4 py-1.5 text-xs font-bold text-[#050a12] bg-[#00df89] rounded-md">Semua</button>
                <button class="px-4 py-1.5 text-xs font-semibold text-gray-400 hover:text-white">Aktif</button>
                <button class="px-4 py-1.5 text-xs font-semibold text-gray-400 hover:text-white">Selesai</button>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-[#00df89]/10 border border-[#00df89] text-[#00df89] px-4 py-3 rounded-xl mb-6 font-semibold text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#0b1322]/80 backdrop-blur-md border border-slate-800/80 rounded-2xl overflow-hidden table-scroll overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-white/5 border-b border-slate-800 text-xs text-gray-400 uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">ID Pesanan</th>
                        <th class="py-4 px-6 font-semibold">Nama Pelanggan</th>
                        <th class="py-4 px-6 font-semibold">Ruangan</th>
                        <th class="py-4 px-6 font-semibold">Tgl & Waktu Main</th>
                        <th class="py-4 px-6 font-semibold">Durasi</th>
                        <th class="py-4 px-6 font-semibold">Total Harga</th>
                        <th class="py-4 px-6 font-semibold">Status</th>
                        <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-800/50">
                    
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-4 px-6 text-gray-400 font-mono">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 font-bold text-white">{{ $booking->customer_name ?? 'Pelanggan Umum' }}</td>
                        <td class="py-4 px-6 text-[#00df89] font-semibold">{{ $booking->room->name ?? 'Ruangan Terhapus' }}</td>
                        <td class="py-4 px-6 text-gray-300">
                            {{ \Carbon\Carbon::parse($booking->start_time)->format('d M Y') }} <br>
                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} WIB</span>
                        </td>
                        <td class="py-4 px-6 text-gray-300">{{ $booking->duration ?? 1 }} Jam</td>
                        <td class="py-4 px-6 font-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            @if(strtolower($booking->status) == 'selesai')
                                <span class="bg-blue-500/10 border border-blue-500/20 text-blue-400 py-1 px-3 rounded-full text-xs font-bold tracking-wider">SELESAI</span>
                            @elseif(strtolower($booking->status) == 'bermain')
                                <span class="bg-[#00df89]/10 border border-[#00df89]/20 text-[#00df89] py-1 px-3 rounded-full text-xs font-bold tracking-wider animate-pulse">BERMAIN</span>
                            @else
                                <span class="bg-yellow-500/10 border border-yellow-500/20 text-yellow-500 py-1 px-3 rounded-full text-xs font-bold tracking-wider">PENDING</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="bg-white/5 hover:bg-white/10 border border-slate-700 p-2 rounded-lg text-gray-300 transition-colors" title="Tandai Selesai">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#00df89]"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <span class="text-4xl mb-3">📭</span>
                                <p>Belum ada riwayat pesanan (booking) saat ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </main>

</body>
</html>