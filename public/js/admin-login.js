document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    // Fitur untuk melihat dan menyembunyikan password
    togglePassword.addEventListener('click', function (e) {
        // Toggle tipe input antara 'password' dan 'text'
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Ubah teks tombol
        this.textContent = type === 'password' ? 'Lihat' : 'Sembunyi';
    });

    // Opsional: Mencegah tombol submit diklik berulang kali (double submit)
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.querySelector('.login-btn');
    
    loginForm.addEventListener('submit', function() {
        loginBtn.textContent = 'Memproses...';
        loginBtn.disabled = true;
        loginBtn.style.opacity = '0.7';
    });
});