<!DOCTYPE html> <!-- mendefinisikan tipe dokumen HTML5 -->
<html lang="id"> <!-- bahasa halaman adalah Indonesia -->

<head>
    <meta charset="utf-8"> <!-- encoding karakter supaya tidak rusak -->
    <title>Login | Sistem Perpustakaan</title> <!-- judul halaman di tab browser -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- supaya responsive di HP -->

    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>"> <!-- memanggil CSS bootstrap -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>"> <!-- memanggil icon fontawesome -->

    <style>

        body{
            margin:0; /* menghilangkan margin default browser */
            height:100vh; /* tinggi halaman penuh */
            font-family: 'Poppins', sans-serif; /* font halaman */
            background: linear-gradient(120deg,#1e3c72,#2a5298); /* background gradasi biru */
            display:flex; /* memakai flexbox */
            align-items:center; /* posisi vertikal tengah */
            justify-content:center; /* posisi horizontal tengah */
        }

        .login-wrapper{
            width:900px; /* lebar card login */
            height:520px; /* tinggi card login */
            display:flex; /* supaya kiri kanan sejajar */
            border-radius:25px; /* sudut membulat */
            overflow:hidden; /* menyembunyikan elemen keluar */
            box-shadow:0 30px 80px rgba(0,0,0,0.4); /* bayangan card */
        }

        /* BAGIAN KIRI */
        .login-left{
            width:50%; /* setengah dari card */
            background:linear-gradient(135deg,#667eea,#764ba2); /* background gradasi */
            color:white; /* warna teks putih */
            padding:50px; /* jarak isi */
            display:flex; /* flexbox */
            flex-direction:column; /* isi ke bawah */
            justify-content:center; /* isi tengah vertikal */
        }

        .login-left h2{
            font-weight:700; /* teks tebal */
            margin-bottom:15px; /* jarak bawah */
        }

        .login-left p{
            opacity:0.9; /* sedikit transparan */
        }

        .login-left i{
            font-size:80px; /* ukuran icon besar */
            margin-bottom:20px; /* jarak bawah icon */
        }

        /* BAGIAN KANAN */
        .login-right{
            width:50%; /* setengah card */
            background:rgba(255,255,255,0.95); /* putih transparan */
            padding:50px; /* jarak isi */
            display:flex; /* flexbox */
            flex-direction:column; /* isi ke bawah */
            justify-content:center; /* isi tengah vertikal */
        }

        .form-control{
            height:48px; /* tinggi input */
            border-radius:12px; /* sudut bulat */
        }

        .form-control:focus{
            box-shadow:0 0 0 3px rgba(118,75,162,0.2); /* efek glow saat klik */
            border-color:#764ba2; /* warna border saat aktif */
        }

        .btn-login{
            height:48px; /* tinggi tombol */
            border-radius:12px; /* sudut bulat */
            background:linear-gradient(135deg,#667eea,#764ba2); /* warna tombol */
            border:none; /* hilangkan border */
            color:white; /* teks putih */
            font-weight:600; /* teks agak tebal */
            transition:0.3s; /* animasi halus */
        }

        .btn-login:hover{
            transform:translateY(-2px); /* tombol naik sedikit */
            box-shadow:0 10px 25px rgba(118,75,162,0.4); /* bayangan saat hover */
        }

        .register-link{
            margin-top:15px; /* jarak atas */
            font-size:14px; /* ukuran teks kecil */
        }

        .register-link a{
            color:#764ba2; /* warna link */
            font-weight:600; /* teks tebal */
            text-decoration:none; /* hilangkan garis bawah */
        }

        /* RESPONSIVE UNTUK HP */
        @media(max-width:900px){
            .login-wrapper{
                flex-direction:column; /* card jadi atas bawah */
                width:95%; /* hampir full layar */
                height:auto; /* tinggi menyesuaikan */
            }
            .login-left{
                display:none; /* panel kiri disembunyikan di HP */
            }
            .login-right{
                width:100%; /* panel kanan full */
            }
        }

    </style>
</head>

<body>

<div class="login-wrapper"> <!-- card utama login -->

    <!-- PANEL KIRI -->
    <div class="login-left"> <!-- bagian kiri card -->
        <i class="fas fa-book-reader"></i> <!-- icon perpustakaan -->
        <h2>Sistem Perpustakaan</h2> <!-- judul sistem -->
        <p>Kelola buku, anggota, dan peminjaman dengan sistem modern & efisien.</p> <!-- deskripsi -->
    </div>

    <!-- PANEL KANAN -->
    <div class="login-right"> <!-- bagian form login -->

        <h4 class="mb-4 text-center fw-bold">Login Akun</h4> <!-- judul login -->

        <form action="<?= site_url('auth_login/login') ?>" method="post"> <!-- form login kirim ke controller -->

            <div class="mb-3"> <!-- jarak bawah -->
                <label>Username</label> <!-- label input -->
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required> <!-- input username -->
            </div>

            <div class="mb-3"> <!-- jarak bawah -->
                <label>Password</label> <!-- label password -->
                <div class="input-group"> <!-- group input + icon -->
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required> <!-- input password -->
                    
                    <span class="input-group-text" id="togglePw" style="cursor:pointer;"> <!-- tombol show password -->
                        <i class="fa fa-eye"></i> <!-- icon mata -->
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100"> <!-- tombol login -->
                <i class="fas fa-sign-in-alt"></i> Masuk <!-- icon + teks -->
            </button>

            <div class="register-link text-center"> <!-- link daftar -->
                Belum punya akun?
                <a href="<?= site_url('registrasi-anggota') ?>">Daftar sekarang</a> <!-- link halaman registrasi -->
            </div>

        </form>

    </div>

</div>

<script>

    // mengambil tombol show password
    document.getElementById('togglePw').addEventListener('click', function(){

        // mengambil input password
        const password = document.getElementById('password');

        // jika tipe password maka ubah jadi text, jika text jadi password
        password.type = password.type === 'password' ? 'text' : 'password';

        // mengganti icon mata
        this.querySelector('i').classList.toggle('fa-eye-slash');

    });

</script>

</body>
</html>