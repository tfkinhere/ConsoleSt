<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KONSERF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glow-bg {
            background: radial-gradient(circle at center, rgba(0, 223, 137, 0.1) 0%, rgba(5, 10, 18, 1) 70%);
        }
    </style>
</head>
<body class="bg-[#050a12] text-white h-screen flex items-center justify-center glow-bg">

    <div class="w-full max-w-md bg-[#0b1322] p-8 rounded-2xl border border-slate-800 shadow-2xl relative z-10">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">KON<span class="text-[#00df89]">SERF</span></h1>
            <p class="text-gray-400 text-sm">Masuk ke Panel Admin</p>
        </div>

        <form action="{{ route('login.process') }}" method="POST" class="space-y-6">
            @csrf

            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-3 rounded-lg text-sm text-center">
                    Gagal masuk! Cek kembali username dan password Anda.
                </div>
            @endif

            <div>
                <label class="block text-gray-400 text-sm mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                    class="w-full bg-[#050a12] border border-slate-700 text-white rounded-lg p-3 focus:outline-none focus:border-[#00df89] focus:ring-1 focus:ring-[#00df89]">
                
                @error('username')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           class="w-full bg-[#050a12] border border-slate-700 text-white rounded-lg px-4 py-3 pr-12 focus:outline-none focus:border-[#00df89] focus:ring-1 focus:ring-[#00df89]">
                    
                    <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#00df89] focus:outline-none transition-colors">
                        <span id="eye-icon" class="text-lg">👁️</span>
                    </button>
                </div>
                
                @error('password')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-[#00df89] hover:bg-[#00c67a] text-[#050a12] font-bold py-3.5 rounded-lg transition-colors mt-4">
                MASUK
            </button>
        </form>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text'; // Tampilkan password
                eyeIcon.innerText = '🔒';     // Ubah ikon jadi gembok tutup
            } else {
                passwordInput.type = 'password'; // Sembunyikan password
                eyeIcon.innerText = '👁️';     // Balikkan jadi ikon mata
            }
        }
    </script>

</body>
</html>