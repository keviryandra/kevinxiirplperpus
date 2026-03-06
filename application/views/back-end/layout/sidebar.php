<?php
$role = $this->session->userdata('role'); // Mengambil data role user dari session (admin / siswa)
$current = uri_string(); // Mengambil URL halaman yang sedang dibuka
?>

<style>

/* ===== CONTAINER SIDEBAR MODERN (MODEL BARU VERTICAL BAR STYLE) ===== */
.nav-left-sidebar{
    width:240px; /* Lebar sidebar lebih ramping */
    min-height:100vh; /* Tinggi mengikuti layar */
    background:#020617; /* Background hitam pekat modern */
    color:#e5e7eb; /* Warna teks utama */
    position:fixed; /* Sidebar tetap */
    left:0;
    top:0;

    /* efek depth supaya tidak flat */
    box-shadow:8px 0 30px rgba(0,0,0,.5);

    /* animasi */
    transition:.3s ease;
}

/* ===== BAGIAN HEADER SIDEBAR ===== */
.sidebar-header{
    padding:24px 18px;
    text-align:left; /* sekarang rata kiri */

    /* garis pemisah lembut */
    border-bottom:1px solid rgba(255,255,255,.05);
}

/* ===== ICON / LOGO SISTEM ===== */
.logo-box{
    width:42px;
    height:42px;

    /* bentuk kotak rounded */
    border-radius:10px;

    /* warna gradient modern */
    background:linear-gradient(135deg,#4f46e5,#06b6d4);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:20px;

    /* glow halus */
    box-shadow:0 0 15px rgba(79,70,229,.5);

    margin-bottom:10px;
}

/* ===== JUDUL APLIKASI ===== */
.sidebar-header h5{
    margin:0;
    font-size:14px;
    font-weight:700;
}

/* ===== INFORMASI ROLE USER ===== */
.sidebar-header small{
    font-size:11px;
    color:#94a3b8;
}

/* ===== CONTAINER MENU SIDEBAR ===== */
.menu-list{
    padding-top:15px;
}

/* ===== LINK MENU SIDEBAR (MODEL LIST SIMPLE) ===== */
.nav-link{

    color:#cbd5f5;

    padding:12px 16px;

    margin:4px 10px;

    border-radius:8px;

    font-size:14px;

    display:flex;
    align-items:center;

    gap:10px;

    position:relative;

    transition:.25s;
}

/* ===== ICON MENU ===== */
.nav-link i{
    width:20px;
    text-align:center;
    font-size:15px;
}

/* ===== EFEK HOVER MENU (GLOW HALUS) ===== */
.nav-link:hover{

    background:rgba(255,255,255,.05);

    color:#fff;

    /* efek glow hover */
    box-shadow:0 0 10px rgba(99,102,241,.2);
}

/* ===== MENU AKTIF (MODEL BAR KIRI) ===== */
.nav-link.active{

    color:#fff;

    background:rgba(99,102,241,.15);

    /* indikator garis kiri */
    border-left:3px solid #6366f1;

    padding-left:13px;
}

/* ===== CONTAINER SUBMENU ===== */
.submenu{
    padding-left:12px;
}

/* ===== STYLE LINK SUBMENU ===== */
.submenu .nav-link{

    font-size:13px;

    padding:9px 16px;

    color:#a5b4fc;
}

/* ===== HOVER SUBMENU ===== */
.submenu .nav-link:hover{
    background:rgba(99,102,241,.08);
}

/* ===== ICON PANAH DROPDOWN ===== */
.dropdown-arrow{
    margin-left:auto;

    font-size:11px;

    opacity:.7;

    transition:transform .3s;
}

/* ===== ROTASI PANAH SAAT MENU TERBUKA ===== */
.nav-link[aria-expanded="true"] .dropdown-arrow{
    transform:rotate(90deg);
}

/* ===== PEMISAH MENU SIDEBAR ===== */
.nav-divider{
    padding:14px 18px;

    font-size:10px;

    color:#64748b;

    text-transform:uppercase;

    letter-spacing:1.5px;
}

/* ===== STYLE MODAL KONFIRMASI LOGOUT ===== */
.logout-modal{
    border-radius:16px;
    border:none;

    /* shadow lebih elegan */
    box-shadow:0 18px 40px rgba(0,0,0,.35);
}

/* ===== ICON DI DALAM MODAL LOGOUT ===== */
.logout-icon{

    width:65px;
    height:65px;

    border-radius:50%;

    background:linear-gradient(135deg,#ef4444,#b91c1c);

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0 auto;

    color:#fff;

    font-size:26px;
}

/* ===== TOMBOL KONFIRMASI LOGOUT ===== */
.btn-logout{

    background:linear-gradient(135deg,#ef4444,#dc2626);

    border:none;

    color:#fff;

    border-radius:8px;

    padding:10px 22px;

    transition:.25s;
}

/* ===== HOVER TOMBOL LOGOUT ===== */
.btn-logout:hover{

    transform:scale(1.05);

    box-shadow:0 8px 20px rgba(239,68,68,.45);
}

</style>

<!-- ===== SIDEBAR ===== -->
<div class="nav-left-sidebar">

    <!-- HEADER SIDEBAR -->
    <div class="sidebar-header">
        
        <h5>Sistem Perpustakaan</h5> <!-- Judul sistem -->

        <small class="text-capitalize"><?= $role ?></small> 
        <!-- Menampilkan role user (admin / siswa) -->

    </div>

    <!-- MENU SIDEBAR -->
    <div class="menu-list">

        <ul class="navbar-nav flex-column w-100">

            <!-- MENU DASHBOARD -->
            <li class="nav-item">
                <a class="nav-link <?= $current == 'halaman-sistem' ? 'active' : '' ?>"
                   href="<?= site_url('halaman-sistem') ?>">
                   
                    <i class="fa fa-home"></i> <!-- Icon dashboard -->

                    <span>Dashboard</span>

                </a>
            </li>


            <?php if ($role === 'admin'): ?>
            <!-- Jika role ADMIN tampilkan menu ini -->


            <!-- ===== MASTER DATA ===== -->
            <li class="nav-item">

                <a class="nav-link"
                   data-toggle="collapse"
                   href="#masterMenu"
                   aria-expanded="<?= (strpos($current,'data-buku')!==false || strpos($current,'data-anggota')!==false) ? 'true' : 'false' ?>">

                    <i class="fas fa-database"></i> <!-- Icon database -->

                    <span>Master Data</span>

                    <i class="fas fa-dropdown-arrow"></i> <!-- Icon panah -->

                </a>

                <!-- SUBMENU MASTER DATA -->
                <div id="masterMenu"
                     class="collapse submenu <?= (strpos($current,'data-buku')!==false || strpos($current,'data-anggota')!==false) ? 'show' : '' ?>">

                    <a class="nav-link <?= $current == 'data-buku' ? 'active' : '' ?>"
                       href="<?= site_url('data-buku') ?>">
                        Data Buku
                    </a>

                    <a class="nav-link <?= $current == 'data-anggota' ? 'active' : '' ?>"
                       href="<?= site_url('data-anggota') ?>">
                        Data Anggota
                    </a>

                </div>
            </li>


            <!-- ===== MENU TRANSAKSI ===== -->
            <li class="nav-item">

                <a class="nav-link"
                   data-toggle="collapse"
                   href="#transaksiMenu"
                   aria-expanded="<?= (strpos($current,'data-peminjaman')!==false || strpos($current,'data-pengembalian')!==false || strpos($current,'data-riwayat')!==false) ? 'true' : 'false' ?>">

                    <i class="fas fa-exchange-alt"></i> <!-- Icon transaksi -->

                    <span>Transaksi</span>

                    <i class="fas fa-dropdown-arrow"></i>

                </a>

                <!-- SUBMENU TRANSAKSI -->
                <div id="transaksiMenu"
                     class="collapse submenu <?= (strpos($current,'data-peminjaman')!==false || strpos($current,'data-pengembalian')!==false || strpos($current,'data-riwayat')!==false) ? 'show' : '' ?>">

                    <a class="nav-link <?= $current == 'data-riwayat' ? 'active' : '' ?>"
                       href="<?= site_url('data-riwayat') ?>">
                       Riwayat
                    </a>

                    <a class="nav-link <?= $current == 'data-peminjaman' ? 'active' : '' ?>"
                       href="<?= site_url('data-peminjaman') ?>">
                       Peminjaman
                    </a>

                    <a class="nav-link <?= $current == 'data-pengembalian' ? 'active' : '' ?>"
                       href="<?= site_url('data-pengembalian') ?>">
                       Pengembalian
                    </a>

                </div>
            </li>


            <?php elseif ($role === 'siswa'): ?>
            <!-- Jika role SISWA tampilkan menu ini -->


            <!-- MENU PEMINJAMAN -->
            <li class="nav-item">
                <a class="nav-link <?= $current == 'data-peminjaman' ? 'active' : '' ?>"
                   href="<?= site_url('data-peminjaman') ?>">

                    <i class="fas fa-book"></i>

                    <span>Peminjaman</span>

                </a>
            </li>


            <!-- MENU PENGEMBALIAN -->
            <li class="nav-item">
                <a class="nav-link <?= $current == 'data-pengembalian' ? 'active' : '' ?>"
                   href="<?= site_url('data-pengembalian') ?>">

                    <i class="fas fa-undo"></i>

                    <span>Pengembalian</span>

                </a>
            </li>

            <?php endif; ?>


            <!-- ===== DIVIDER ===== -->
            <li class="nav-divider mt-3">Keluar</li>


            <!-- ===== MENU LOGOUT ===== -->
            <li class="nav-item">

                <a href="javascript:void(0)"
                   class="nav-link text-danger"
                   data-toggle="modal"
                   data-target="#modalLogout">

                    <i class="fas fa-sign-out-alt"></i>

                    <span>Logout</span>

                </a>

            </li>

        </ul>

    </div>

</div>


<!-- ===== MODAL KONFIRMASI LOGOUT ===== -->
<div class="modal fade" id="modalLogout" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content logout-modal">

            <div class="modal-body text-center p-4">

                <div class="logout-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>

                <h5 class="mt-3">Konfirmasi Logout</h5>

                <p class="text-muted mb-4">
                    Apakah kamu yakin ingin keluar dari sistem?
                </p>

                <div class="d-flex justify-content-center">

                    <button class="btn btn-secondary mr-2" data-dismiss="modal">
                        Batal
                    </button>

                    <!-- Tombol logout -->
                    <a href="<?= site_url('logout-sistem') ?>" class="btn btn-logout">
                        Logout
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>