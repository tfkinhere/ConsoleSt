<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Room Reservation Website</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#050a12] text-white h-full font-sans antialiased relative overflow-x-hidden content-glow">

   <header class="sticky top-0 z-50 w-full bg-[#050a12]/80 backdrop-blur-md border-b border-slate-800/50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        
        <a href="/" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                <div class="bg-[#00df89] p-2 rounded-lg text-[#050a12]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M12 8V4H8"/><path d="M9 13h.01"/><path d="M15 13h.01"/><path d="M10 16h4"/></svg>
                </div>
                <span class="font-bold text-xl tracking-wider text-white">KONSERF</span>
            </a>

        <nav class="flex items-center gap-8">
            <a href="#" class="border border-[#00df89]/50 hover:bg-[#00df89]/10 text-[#00df89] px-5 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition-all">
                Admin
            </a>
        </nav>
        
    </div>
</header>

    <main class="max-w-7xl mx-auto px-6 pt-16 flex flex-col items-center text-center relative z-10">
        <div class="inline-flex items-center gap-2 border border-[#00df89]/20 bg-[#00df89]/5 text-[#00df89] px-4 py-1.5 rounded-full text-xs font-medium tracking-wide mb-8 backdrop-blur-sm">
            <span>✨</span> Next-Generation Room Booking System
        </div>

        <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight max-w-4xl leading-[1.15]">
            Pemesanan Ruangan <br>
            <span class="text-[#00df89] drop-shadow-[0_0_30px_rgba(0,223,137,0.2)]">Otomatis</span>
        </h1>

        

        <a href="{{ route('rooms.index') }}" class="mt-8 bg-[#00df89] hover:bg-[#00c67a] text-[#050a12] font-semibold px-7 py-3.5 rounded-full flex items-center gap-2 shadow-[0_0_25px_rgba(0,223,137,0.4)] transition-all hover:scale-105 duration-200">
            View Rooms
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="12" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-6xl mt-24">
            <div class="bg-[#0b1322]/60 border border-slate-800/80 p-7 rounded-2xl text-left backdrop-blur-md transition-all hover:border-slate-700">
                <div class="bg-[#00df89] w-10 h-10 rounded-xl flex items-center justify-center text-[#050a12] mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Instant Booking</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Booking ruang dengan cepat, kapan, dan dimana saja!.</p>
            </div>

            <div class="bg-[#0b1322]/60 border border-slate-800/80 p-7 rounded-2xl text-left backdrop-blur-md transition-all hover:border-slate-700">
                <div class="bg-[#00df89] w-10 h-10 rounded-xl flex items-center justify-center text-[#050a12] mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.886H3.886L8.65 12.426 6.738 18.312 12 14.674l5.262 3.638-1.912-5.886 4.764-4.54h-6.202L12 3Z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Banyak Promo</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Dapatkan penawaran spesial jika sering berkunjung.</p>
            </div>

            <div class="bg-[#0b1322]/60 border border-slate-800/80 p-7 rounded-2xl text-left backdrop-blur-md transition-all hover:border-slate-700">
                <div class="bg-[#00df89] w-10 h-10 rounded-xl flex items-center justify-center text-[#050a12] mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Fasilitas Lengkap</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Dapatkan pengalaman bermain yang menyenangkan.</p>
            </div>
        </section>

        <section class="grid grid-cols-2 md:grid-cols-4 gap-8 w-full max-w-5xl mt-24 mb-16 border-t border-slate-800/60 pt-12">
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-[#00df89]">10+</div>
                <div class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Rooms Available</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-[#00df89]">1K+</div>
                <div class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Happy Customers</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-[#00df89]">24/7</div>
                <div class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Support Available</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-[#00df89]">5★</div>
                <div class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Average Rating</div>
            </div>
        </section>
    </main>

</body>
</html>