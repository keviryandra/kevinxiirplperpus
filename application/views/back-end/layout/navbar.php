<div class="dashboard-header"> <!-- pembungkus header dashboard -->

    <nav class="navbar navbar-expand-lg fixed-top custom-navbar"> <!-- navbar bootstrap + custom style -->

        <!-- LEFT : LOGO / NAMA SISTEM -->
        <a class="navbar-brand d-flex align-items-center"
           href="<?= site_url('halaman-sistem') ?>"> <!-- link menuju halaman utama sistem -->

            <span class="ml-2">PERPUSTAKAAN</span> <!-- nama sistem -->
        </a>

        <!-- RIGHT : AREA USER -->
        <!-- INFO USER LOGIN -->
<!-- ===== AREA USER LOGIN DI UJUNG KANAN NAVBAR ===== -->
<div class="user-area dropdown"> <!-- container user + dropdown -->

    <!-- TOMBOL USER YANG BISA DI KLIK -->
    <a class="user-trigger"
       href="#"
       role="button"
       data-toggle="dropdown"> <!-- memicu dropdown -->

        <!-- ICON USER -->
        <div class="user-avatar">
            <i class="fas fa-user"></i>
        </div>

        <!-- TEXT ROLE USER -->
        <span class="user-role text-capitalize">
            <?= $this->session->userdata('role'); ?> 
            <!-- menampilkan role user dari session -->
        </span>

        <!-- ICON PANAH DROPDOWN -->
        <i class="fas fa-chevron-down user-arrow"></i>

    </a>

    <!-- ===== MENU DROPDOWN USER ===== -->
    <div class="dropdown-menu dropdown-menu-right user-menu">

        <!-- ITEM LOGOUT -->
        <a class="dropdown-item logout-item"
           href="<?= site_url('logout-sistem') ?>">

            <i class="fas fa-sign-out-alt"></i>
            Logout

        </a>

    </div>

</div>

    </nav>

</div>

<style>

/* ===== NAVBAR UTAMA ===== */
.custom-navbar {
    background: linear-gradient(90deg,#020617,#0f172a); /* background gradasi gelap */
    padding: 10px 25px; /* jarak dalam navbar */
    height: 70px; /* tinggi navbar */
    box-shadow: 0 5px 25px rgba(0,0,0,.4); /* bayangan navbar */
    border-bottom: 1px solid rgba(255,255,255,.05); /* garis bawah tipis */
}

/* ===== BRAND / NAMA SISTEM ===== */
.navbar-brand {
    color: #fff !important; /* warna teks putih */
    font-weight: 600; /* teks tebal */
    font-size: 18px; /* ukuran teks */
    letter-spacing: 1px; /* jarak huruf */
}

/* ===== LOGO BOX (kalau pakai icon/logo) ===== */
.nav-logo {
    width: 40px; /* lebar logo */
    height: 40px; /* tinggi logo */
    border-radius: 12px; /* sudut membulat */
    background: linear-gradient(135deg,#3b82f6,#6366f1); /* gradasi biru */
    display: flex; /* flexbox */
    align-items: center; /* tengah vertikal */
    justify-content: center; /* tengah horizontal */
    color: #fff; /* warna icon */
    font-size: 18px; /* ukuran icon */
    box-shadow: 0 8px 20px rgba(59,130,246,.4); /* bayangan logo */
}

/* ===== BOX USER ===== */
.user-box {
    color: #cbd5e1; /* warna teks abu terang */
    display: flex; /* flexbox */
    align-items: center; /* sejajar vertikal */
    font-size: 14px; /* ukuran teks */
}

/* ICON USER */
.user-box i {
    font-size: 18px; /* ukuran icon */
}

/* ===== TOMBOL LOGOUT ===== */
.btn-logout-top {
    background: linear-gradient(135deg,#dc2626,#991b1b); /* warna merah gradasi */
    border: none; /* hilangkan border */
    color: #fff; /* teks putih */
    border-radius: 10px; /* sudut bulat */
    padding: 6px 12px; /* jarak isi tombol */
    transition: .3s; /* animasi hover */
}

/* EFEK HOVER LOGOUT */
.btn-logout-top:hover {
    box-shadow: 0 8px 20px rgba(220,38,38,.5); /* bayangan merah saat hover */
}

</style>