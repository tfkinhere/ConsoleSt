<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Rooms - AUTBOT</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Efek lampu bersinar hijau di background */
        .content-glow::after {
            content: "";
            position: absolute;
            width: 700px;
            height: 700px;
            bottom: -20%;
            right: -10%;
            background: radial-gradient(circle, rgba(0, 223, 137, 0.05) 0%, rgba(5, 10, 18, 0) 70%);
            z-index: 1;
            pointer-events: none;
        }

        /* Styling khusus untuk slider bulat agar rapi warna hijau */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #00df89;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(0, 223, 137, 0.8);
        }
    </style>
</head>
<body class="bg-[#050a12] text-white min-h-full font-sans antialiased relative overflow-x-hidden content-glow">

    <header class="sticky top-0 z-50 w-full bg-[#050a12]/80 backdrop-blur-md border-b border-slate-800/40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                <div class="bg-[#00df89] p-2 rounded-lg text-[#050a12]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M12 8V4H8"/><path d="M9 13h.01"/><path d="M15 13h.01"/><path d="M10 16h4"/></svg>
                </div>
                <span class="font-bold text-xl tracking-wider text-white">KONSERF</span>
            </a>

            <nav class="flex items-center gap-8">
                <a href="{{ route('rooms.index') }}" class="text-gray-300 hover:text-[#00df89] transition-colors text-sm font-medium">Rooms</a>
                <button id="menuBtn" class="text-gray-300 hover:text-[#00df89] transition-colors text-sm font-medium flex items-center gap-1">
                    Menu <span>☰</span>
                </button>
                <a href="#" class="border border-[#00df89]/50 hover:bg-[#00df89]/10 text-[#00df89] px-5 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition-all">
                    Login
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 pt-12 pb-24 relative z-10">
        
        <div class="mb-10">
            <h1 class="text-4xl font-bold tracking-tight text-white mb-2">Available Rooms</h1>
            <p class="text-gray-400 text-sm">Discover and book the perfect space for your needs</p>
        </div>

<section class="grid grid-cols-1 md:grid-cols-3 gap-6" id="roomsGrid">
    
    @foreach($rooms as $room)
    @if($room->status == 'full')
    <span class="text-xs font-bold uppercase tracking-wider text-red-500 bg-red-500/10 px-2.5 py-1 rounded-md border border-red-500/20 shadow-[0_0_15px_rgba(239,68,68,0.1)]">
        ● Full
    </span>
@else
    <span class="text-xs font-bold uppercase tracking-wider text-[#00df89] bg-[#00df89]/10 px-2.5 py-1 rounded-md border border-[#00df89]/20 shadow-[0_0_15px_rgba(0,223,137,0.1)]">
        ● Available Now
    </span>
@endif


@if($room->status == 'full')
    <button disabled class="w-full bg-slate-900 border border-slate-800 text-gray-600 font-bold py-3 rounded-xl text-xs uppercase tracking-wider cursor-not-allowed">
        Room Unavailable (Full)
    </button>
@else
    <a href="{{ route('room.details', $room->id) }}" class="block w-full text-center bg-[#0b1322] border border-slate-800 hover:border-[#00df89] text-white hover:text-[#00df89] font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition-all">
        Book Room Now
    </a>
@endif
    <div class="room-card bg-[#0b1322]/50 border border-slate-800/70 rounded-2xl overflow-hidden relative" 
         data-type="{{ $room->type }}" 
         data-price="{{ $room->price }}">
         
        @if(!$room->is_available)
        <div class="absolute inset-0 bg-[#050a12]/70 backdrop-blur-[2px] z-20 flex flex-col items-center justify-center">
            <span class="bg-slate-800/80 border border-slate-700 text-gray-300 font-bold text-sm px-6 py-2 rounded-xl">Not Available</span>
        </div>
        @endif

        <div class="relative h-48 w-full bg-slate-900">
            <img src="{{ asset($room->image_url) }}" class="w-full h-full object-cover">
            <span class="absolute top-3 right-3 bg-[#00df89] text-[#050a12] text-[11px] font-bold px-2.5 py-0.5 rounded-md capitalize">{{ $room->type }}</span>
        </div>
        
        <div class="p-5 {{ !$room->is_available ? 'opacity-40' : '' }}">
            <h3 class="room-title text-lg font-bold text-white mb-1">{{ $room->name }}</h3>
            <p class="text-gray-400 text-xs line-clamp-2 mb-4">{{ $room->description }}</p>
            
            <div class="flex justify-between items-center text-sm mb-6">
    <span class="text-gray-400 flex items-center gap-1">👥 Up to {{ $room->capacity }}</span>
    <div>
        <span class="text-[#00df89] font-bold">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
        <span class="text-gray-500 text-xs">/jam</span>
    </div>
</div>

            <a href="{{ route('room.details', $room->id) }}" class="w-full bg-[#00df89] text-[#050a12] font-semibold py-2.5 rounded-xl text-xs flex items-center justify-center gap-1">
                View Details <span>→</span>
            </a>
        </div>
    </div>
    @endforeach

    </main>

</body>
</html>