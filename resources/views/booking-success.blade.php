<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - KONSERF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-white flex flex-col min-h-full font-sans antialiased justify-center items-center px-6">

    <div class="max-w-md w-full bg-[#0b1322] border border-slate-900 rounded-3xl p-8 text-center shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-[#00df89]/10 rounded-full blur-3xl"></div>
        
        <div class="w-20 h-20 bg-[#00df89]/10 text-[#00df89] rounded-full flex items-center justify-center mx-auto mb-6 border border-[#00df89]/20 shadow-[0_0_30px_rgba(0,223,137,0.15)]">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-10 h-10">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight mb-2 text-white">Payment Successful!</h1>
        <p class="text-gray-400 text-sm mb-6">Thank you for your payment. Your reservation for <span class="text-[#00df89] font-semibold">{{ $room->name }}</span> has been confirmed.</p>

        <div class="bg-[#050a12] border border-slate-900/60 rounded-xl p-4 mb-8 text-left space-y-2">
            <div class="flex justify-between text-xs text-gray-500">
                <span>Room Name:</span>
                <span class="text-white font-medium">{{ $room->name }}</span>
            </div>
            <div class="flex justify-between text-xs text-gray-500">
                <span>Status:</span>
                <span class="text-red-500 font-bold uppercase tracking-wider bg-red-500/10 px-2 py-0.5 rounded text-[10px]">Full / Booked</span>
            </div>
        </div>

        <a href="{{ route('rooms.index') }}" class="block w-full bg-gradient-to-r from-[#00df89] to-[#00b36e] text-[#050a12] font-bold py-3.5 rounded-xl text-sm shadow-[0_4px_20px_rgba(0,223,137,0.2)] hover:opacity-90 transition-all">
            Back to Rooms
        </a>
    </div>

</body>
</html>