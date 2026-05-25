<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $room->name }} - Smart Room Reservation</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#050a12] text-white min-h-full font-sans antialiased relative overflow-x-hidden">

    <header class="sticky top-0 z-50 w-full bg-[#050a12]/80 backdrop-blur-md border-b border-slate-800/40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                <div class="bg-[#00df89] p-2 rounded-lg text-[#050a12]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M12 8V4H8"/><path d="M9 13h.01"/><path d="M15 13h.01"/><path d="M10 16h4"/></svg>
                </div>
                <span class="font-bold text-xl tracking-wider text-white">KONSERF</span>
            </a>
            <nav class="flex items-center gap-8">
                <a href="{{ route('rooms.index') }}" class="text-[#00df89] text-sm font-medium">Rooms</a>
                <button class="text-gray-300 hover:text-[#00df89] transition-colors text-sm font-medium flex items-center gap-1">
                    Menu <span>☰</span>
                </button>
                <a href="#" class="bg-[#00df89] hover:bg-[#00c67a] text-[#050a12] px-5 py-2 rounded-xl text-sm font-medium transition-all">
                    Login
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 pt-8 pb-24 relative z-10">
        
        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-[#00df89] transition-colors mb-8 text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Rooms
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] gap-12">
            
            <div class="flex flex-col gap-4">
                <div class="w-full h-[400px] rounded-2xl overflow-hidden border border-slate-800/50 bg-slate-900 relative group">
                    <img id="mainImage" src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="flex flex-col">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="inline-block border border-[#00df89]/30 bg-[#00df89]/10 text-[#00df89] text-[11px] font-bold px-2.5 py-1 rounded-md mb-3 capitalize">
                            {{ $room->type }}
                        </span>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">
                            {{ $room->name }}
                        </h1>
                        <div class="text-sm text-gray-400">
                            👥 Up to {{ $room->capacity }} people
                        </div>
                    </div>
                    <div class="text-right">
                <div class="text-3xl font-bold text-[#00df89]">Rp{{ number_format($room->price, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-500 mt-1">per hours</div>
                    </div>
                </div>

                <div class="mt-4 mb-8 pt-6 border-t border-slate-800/40">
                    <h3 class="text-lg font-bold text-white mb-2">Description</h3>
                    <p class="text-gray-400 text-sm leading-relaxed whitespace-pre-line">
                        {{ $room->description }}
                    </p>
                </div>

                <div class="bg-[#0b1322] border border-slate-800 rounded-2xl p-6 mb-6">
    <h3 class="text-white font-bold mb-4">Pricing</h3>
    <div class="flex justify-between text-sm text-gray-400 mb-2">
        <span>Base Rate</span> <span>Rp{{ number_format($room->price, 0, ',', '.') }} / jam</span>
    </div>
    <div class="flex justify-between text-sm text-gray-400 mb-4 pb-4 border-b border-slate-700">
        <span>Deposit Required</span> <span class="text-[#00df89]">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
    </div>
    <div class="flex justify-between font-bold text-white text-lg">
        <span>Pay Now</span> <span>Rp{{ number_format($room->price, 0, ',', '.') }}</span>
    </div>
                </div>

                <a href="{{ route('room.checkout', $room->id) }}" class="w-full bg-[#00df89] hover:bg-[#00c67a] text-[#050a12] font-bold py-4 rounded-xl text-sm transition-all shadow-[0_0_20px_rgba(0,223,137,0.2)]">
                    Reserve Room
                </a>

            </div>
        </div>
    </main>

</body>
</html>