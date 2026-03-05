<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"> <!-- encoding karakter -->
    <title>Registrasi | Sistem Perpustakaan</title> <!-- judul halaman -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- responsive mobile -->

    <!-- CSS Bootstrap untuk layout -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
    
    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">

<style>

/* ================= BODY ================= */
body{
    margin:0; /* hilangkan margin default browser */
    height:100vh; /* tinggi layar penuh */
    font-family: 'Poppins', sans-serif; /* font utama */
    background: linear-gradient(120deg,#1e3c72,#2a5298); /* background gradasi */
    display:flex; /* supaya bisa center */
    align-items:center; /* center vertikal */
    justify-content:center; /* center horizontal */
}

/* ================= WRAPPER ================= */
.wrapper{
    width:1000px; /* lebar container */
    height:600px; /* tinggi container */
    display:flex; /* layout kiri kanan */
    border-radius:25px; /* sudut melengkung */
    overflow:hidden; /* agar isi tidak keluar */
    box-shadow:0 30px 80px rgba(0,0,0,0.4); /* bayangan */
}

/* ================= PANEL KIRI ================= */
.left-panel{
    width:45%; /* lebar panel kiri */
    background:linear-gradient(135deg,#667eea,#764ba2); /* warna gradient */
    color:white; /* warna teks */
    padding:50px; /* jarak dalam */
    display:flex;
    flex-direction:column; /* susunan vertikal */
    justify-content:center; /* center isi */
}

.left-panel i{
    font-size:70px; /* ukuran icon */
    margin-bottom:20px; /* jarak bawah */
}

.left-panel h2{
    font-weight:700; /* teks tebal */
    margin-bottom:15px;
}

.left-panel p{
    opacity:0.9; /* sedikit transparan */
}

/* ================= PANEL KANAN ================= */
.right-panel{
    width:55%; /* lebar panel kanan */
    background:rgba(255,255,255,0.95); /* background putih transparan */
    padding:40px; /* jarak dalam */
    overflow-y:auto; /* scroll jika form panjang */
}

/* ================= INPUT ================= */
.form-control{
    height:48px; /* tinggi input */
    border-radius:12px; /* sudut melengkung */
}

textarea.form-control{
    height:90px; /* tinggi textarea */
}

.form-control:focus{
    box-shadow:0 0 0 3px rgba(118,75,162,0.2); /* efek glow */
    border-color:#764ba2; /* warna border saat aktif */
}

/* ================= BUTTON REGISTER ================= */
.btn-register{
    height:48px; /* tinggi tombol */
    border-radius:12px; /* sudut melengkung */
    background:linear-gradient(135deg,#667eea,#764ba2); /* warna gradient */
    border:none; /* tanpa border */
    color:white; /* warna teks */
    font-weight:600;
    transition:0.3s; /* animasi hover */
}

.btn-register:hover{
    transform:translateY(-2px); /* tombol naik sedikit */
    box-shadow:0 10px 25px rgba(118,75,162,0.4); /* bayangan */
}

/* ================= BUTTON LOGIN ================= */
.btn-login{
    height:48px;
    border-radius:12px;
    border:2px solid #764ba2; /* border ungu */
    color:#764ba2; /* warna teks */
    font-weight:600;
}

.btn-login:hover{
    background:#764ba2; /* background berubah */
    color:white;
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){

    .wrapper{
        flex-direction:column; /* ubah layout jadi atas bawah */
        width:95%;
        height:auto;
    }

    .left-panel{
        display:none; /* panel kiri disembunyikan di mobile */
    }

    .right-panel{
        width:100%; /* panel kanan full */
    }
}

</style>
</head>
<body>

<!-- ================= CONTAINER UTAMA ================= -->
<div class="wrapper">

    <!-- ================= PANEL KIRI ================= -->
    <div class="left-panel">

        <i class="fas fa-user-plus"></i> <!-- icon registrasi -->

        <h2>Registrasi Anggota</h2> <!-- judul -->

        <p>
        Daftarkan diri Anda untuk menikmati layanan perpustakaan secara online dan modern.
        </p> <!-- deskripsi -->

    </div>

    <!-- ================= PANEL KANAN ================= -->
    <div class="right-panel">

        <h4 class="mb-4 text-center fw-bold">Form Registrasi</h4> <!-- judul form -->

        <!-- ================= FORM ================= -->
        <form id="form-anggota"> <!-- form registrasi -->

            <div class="mb-3">
                <label>NIS</label> <!-- label NIS -->
                <input type="text" name="nis" class="form-control" required> <!-- input NIS -->
            </div>

            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nm_siswa" class="form-control" required> <!-- input nama -->
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" required> <!-- input kelas -->
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea> <!-- textarea alamat -->
            </div>

            <hr> <!-- garis pemisah -->

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" id="username" class="form-control" required> <!-- input username -->
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" id="password" class="form-control" required> <!-- input password -->
            </div>

            <!-- tombol daftar -->
            <button type="submit" class="btn btn-register w-100 mt-2">
                <i class="fa fa-user-plus"></i> Daftar Sekarang
            </button>

            <!-- tombol ke halaman login -->
            <a href="<?= site_url('login-sistem') ?>" class="btn btn-login w-100 mt-3">
                <i class="fa fa-sign-in-alt"></i> Sudah punya akun? Login
            </a>

        </form>

    </div>

</div>

<!-- ================= JAVASCRIPT ================= -->

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script> <!-- library jquery -->

<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.js') ?>"></script> <!-- bootstrap js -->

<script>

$(document).ready(function(){ // jalankan script saat halaman siap

    $('#form-anggota').submit(function(e){ // saat form disubmit

        e.preventDefault(); // mencegah reload halaman

        let formData = new FormData(this); // ambil semua data form

        $.ajax({

            type:'POST', // method POST

            url:'<?= site_url('registrasi-save') ?>', // route controller registrasi

            data:formData, // kirim data form

            processData:false, // wajib false jika pakai FormData

            contentType:false, // agar browser set otomatis

            dataType:'JSON', // response dari server berupa JSON

            success:function(res){ // jika request berhasil

                if(res && res.status){ // jika status sukses

                    alert(res.msg); // tampilkan pesan sukses

                    window.location.href='<?= site_url('login-sistem') ?>'; // redirect ke login

                }else{

                    alert(res ? res.msg : 'Registrasi gagal'); // tampilkan error

                }

            },

            error:function(){

                alert('Terjadi kesalahan server'); // jika server error

            }

        });

    });

});

</script>

</body>
</html>