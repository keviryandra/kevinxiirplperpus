<!DOCTYPE html> <!-- mendefinisikan tipe dokumen HTML5 -->
<html lang="id"> <!-- bahasa halaman adalah Indonesia -->

<head>
    <meta charset="utf-8"> <!-- encoding karakter supaya teks tidak rusak -->
    <title>Registrasi | Sistem Perpustakaan</title> <!-- judul halaman di tab browser -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- supaya responsive di HP -->

    <!-- ================= CSS ================= -->

    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>"> <!-- memanggil CSS Bootstrap -->
    
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>"> <!-- memanggil icon FontAwesome -->

<style>

/* ================= BODY ================= */

body{
    margin:0; /* menghapus margin default browser */
    height:100vh; /* tinggi halaman penuh sesuai layar */
    font-family:'Poppins',sans-serif; /* font utama halaman */
    background:linear-gradient(120deg,#1e3c72,#2a5298); /* background gradasi biru */
    display:flex; /* menggunakan flexbox */
    align-items:center; /* center vertikal */
    justify-content:center; /* center horizontal */
}

/* ================= WRAPPER ================= */

.wrapper{
    width:1000px; /* lebar container utama */
    height:600px; /* tinggi container */
    display:flex; /* layout kiri kanan */
    border-radius:25px; /* sudut melengkung */
    overflow:hidden; /* agar isi tidak keluar dari container */
    box-shadow:0 30px 80px rgba(0,0,0,0.4); /* bayangan container */
}

/* ================= PANEL KIRI ================= */

.left-panel{
    width:45%; /* lebar panel kiri */
    background:linear-gradient(135deg,#667eea,#764ba2); /* background gradasi */
    color:white; /* warna teks putih */
    padding:50px; /* jarak dalam panel */
    display:flex; /* menggunakan flexbox */
    flex-direction:column; /* susunan konten vertikal */
    justify-content:center; /* konten ditengah vertikal */
}

.left-panel i{
    font-size:70px; /* ukuran icon */
    margin-bottom:20px; /* jarak bawah icon */
}

.left-panel h2{
    font-weight:700; /* teks tebal */
    margin-bottom:15px; /* jarak bawah */
}

.left-panel p{
    opacity:0.9; /* sedikit transparan */
}

/* ================= PANEL KANAN ================= */

.right-panel{
    width:55%; /* lebar panel kanan */
    background:rgba(255,255,255,0.95); /* warna putih transparan */
    padding:40px; /* jarak isi */
    overflow-y:auto; /* scroll jika form terlalu panjang */
}

/* ================= INPUT FORM ================= */

.form-control{
    height:48px; /* tinggi input */
    border-radius:12px; /* sudut melengkung */
}

textarea.form-control{
    height:90px; /* tinggi khusus textarea */
}

.form-control:focus{
    box-shadow:0 0 0 3px rgba(118,75,162,0.2); /* efek glow saat input aktif */
    border-color:#764ba2; /* warna border saat aktif */
}

/* ================= BUTTON REGISTER ================= */

.btn-register{
    height:48px; /* tinggi tombol */
    border-radius:12px; /* sudut tombol */
    background:linear-gradient(135deg,#667eea,#764ba2); /* warna gradient */
    border:none; /* tanpa border */
    color:white; /* teks putih */
    font-weight:600; /* teks agak tebal */
    transition:0.3s; /* animasi hover */
}

.btn-register:hover{
    transform:translateY(-2px); /* tombol naik sedikit saat hover */
    box-shadow:0 10px 25px rgba(118,75,162,0.4); /* bayangan saat hover */
}

/* ================= BUTTON LOGIN ================= */

.btn-login{
    height:48px; /* tinggi tombol */
    border-radius:12px; /* sudut melengkung */
    border:2px solid #764ba2; /* border warna ungu */
    color:#764ba2; /* warna teks */
    font-weight:600; /* teks tebal */
}

.btn-login:hover{
    background:#764ba2; /* background berubah saat hover */
    color:white; /* warna teks berubah */
}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){ /* aturan CSS untuk layar kecil */

    .wrapper{
        flex-direction:column; /* layout jadi atas bawah */
        width:95%; /* hampir full layar */
        height:auto; /* tinggi menyesuaikan isi */
    }

    .left-panel{
        display:none; /* panel kiri disembunyikan di HP */
    }

    .right-panel{
        width:100%; /* panel kanan full */
    }

}

</style>
</head>

<body>

<!-- ================= CONTAINER UTAMA ================= -->

<div class="wrapper"> <!-- container utama halaman -->

    <!-- ================= PANEL KIRI ================= -->

    <div class="left-panel"> <!-- panel informasi kiri -->

        <i class="fas fa-user-plus"></i> <!-- icon registrasi -->

        <h2>Registrasi Anggota</h2> <!-- judul -->

        <p>
        Daftarkan diri Anda untuk menikmati layanan perpustakaan secara online dan modern.
        </p> <!-- deskripsi -->

    </div>

    <!-- ================= PANEL KANAN ================= -->

    <div class="right-panel"> <!-- panel form registrasi -->

        <h4 class="mb-4 text-center fw-bold">Form Registrasi</h4> <!-- judul form -->

        <!-- ================= FORM ================= -->

        <form id="form-anggota"> <!-- form registrasi anggota -->

            <div class="mb-3"> <!-- jarak bawah -->
                <label>NIS</label> <!-- label input -->
                <input type="text" name="nis" class="form-control" required> <!-- input NIS -->
            </div>

            <div class="mb-3">
                <label>Nama Lengkap</label> <!-- label nama -->
                <input type="text" name="nm_siswa" class="form-control" required> <!-- input nama lengkap -->
            </div>

            <div class="mb-3">
                <label>Kelas</label> <!-- label kelas -->
                <input type="text" name="kelas" class="form-control" required> <!-- input kelas -->
            </div>

            <div class="mb-3">
                <label>Alamat</label> <!-- label alamat -->
                <textarea name="alamat" class="form-control" required></textarea> <!-- textarea alamat -->
            </div>

            <hr> <!-- garis pemisah -->

            <div class="mb-3">
                <label>Username</label> <!-- label username -->
                <input type="text" name="username" id="username" class="form-control" required> <!-- input username -->
            </div>

            <div class="mb-3">
                <label>Password</label> <!-- label password -->
                <input type="password" name="password" id="password" class="form-control" required> <!-- input password -->
            </div>

            <!-- ================= BUTTON DAFTAR ================= -->

            <button type="submit" class="btn btn-register w-100 mt-2"> <!-- tombol submit -->
                <i class="fa fa-user-plus"></i> Daftar Sekarang <!-- icon + teks -->
            </button>

            <!-- ================= BUTTON LOGIN ================= -->

            <a href="<?= site_url('login-sistem') ?>" class="btn btn-login w-100 mt-3"> <!-- link kembali ke login -->
                <i class="fa fa-sign-in-alt"></i> Sudah punya akun? Login <!-- icon + teks -->
            </a>

        </form>

    </div>

</div>

<!-- ================= JAVASCRIPT ================= -->

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script> <!-- memanggil library jQuery -->

<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.js') ?>"></script> <!-- memanggil JS Bootstrap -->

<script>

$(document).ready(function(){ // menjalankan script ketika halaman selesai dimuat

    $('#form-anggota').submit(function(e){ // ketika form disubmit

        e.preventDefault(); // mencegah reload halaman

        let formData = new FormData(this); // mengambil semua data dari form

        $.ajax({ // menjalankan AJAX

            type:'POST', // method pengiriman POST

            url:'<?= site_url('registrasi-save') ?>', // alamat controller untuk menyimpan data

            data:formData, // data yang dikirim

            processData:false, // wajib false jika menggunakan FormData

            contentType:false, // agar browser mengatur content type otomatis

            dataType:'JSON', // response yang diharapkan adalah JSON

            success:function(res){ // jika request berhasil

                if(res && res.status){ // jika status sukses

                    alert(res.msg); // tampilkan pesan dari server

                    window.location.href='<?= site_url('login-sistem') ?>'; // redirect ke halaman login

                }else{

                    alert(res ? res.msg : 'Registrasi gagal'); // tampilkan pesan error

                }

            },

            error:function(){ // jika server error

                alert('Terjadi kesalahan server'); // tampilkan pesan error

            }

        });

    });

});

</script>

</body>
</html>