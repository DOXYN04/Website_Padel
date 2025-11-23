document.addEventListener('DOMContentLoaded', function() { // untuk memastikan DOM sudah selesai dimuat sebelum menjalankan script

    // Cek apakah elemen-elemen ini ada di halaman
    // Ini untuk menghindari error jika file ini dimuat di halaman lain
    const showRegisterBtn = document.getElementById('show-register');
    const showLoginBtn = document.getElementById('show-login');
    const loginBox = document.getElementById('login-box');
    const registerBox = document.getElementById('register-box');

    // kondisi yang Hanya di  jalankan jika semua elemen ada atau di login.php
    if (showRegisterBtn && showLoginBtn && loginBox && registerBox) {
        
        showRegisterBtn.addEventListener('click', function(e) {  // membuat link yang bertuliskan "Yuk daftar dulu"
            e.preventDefault(); //  untuk Mencegah link berpindah halaman
            loginBox.classList.add('d-none'); //  untuk menyembunyikan box login
            registerBox.classList.remove('d-none'); // untuk menampilkan box register
        });

        showLoginBtn.addEventListener('click', function(e) { // Event listener untuk membuat link yang bertuliskan "Masuk di sini"
            e.preventDefault(); // Mencegah link berpindah halaman
            registerBox.classList.add('d-none'); // Sembunyikan box register
            loginBox.classList.remove('d-none'); // Tampilkan box login
        });
    }

});