<?php
$role = $this->session->userdata('role'); // Mengambil data role user dari session (admin / siswa)
$current = uri_string(); // Mengambil URL halaman yang sedang dibuka
?>

<style>

/* ===== SIDEBAR UTAMA ===== */
.nav-left-sidebar {
    width: 260px; /* Lebar sidebar */
    min-height: 100vh; /* Tinggi minimal 100% layar */
    background: linear-gradient(180deg, #020617, #0f172a); /* Background gradasi gelap */
    color: #fff; /* Warna teks putih */
    position: fixed; /* Sidebar tetap di kiri saat scroll */
    box-shadow: 8px 0 30px rgba(0,0,0,.4); /* Bayangan sidebar */
    transition: all .3s ease; /* Animasi transisi */
}

/* ===== HEADER SIDEBAR ===== */
.sidebar-header {
    padding: 25px 20px; /* Jarak dalam */
    text-align: center; /* Teks di tengah */
    border-bottom: 1px solid rgba(255,255,255,.08); /* Garis pemisah bawah */
}

/* ===== BOX LOGO ===== */
.logo-box {
    width: 60px; /* Lebar logo */
    height: 60px; /* Tinggi logo */
    margin: 0 auto 10px; /* Tengah horizontal */
    border-radius: 18px; /* Sudut membulat */
    background: linear-gradient(135deg, #3b82f6, #1e40af); /* Background gradasi biru */
    display: flex; /* Flexbox */
    align-items: center; /* Tengah vertikal */
    justify-content: center; /* Tengah horizontal */
    font-size: 26px; /* Ukuran icon */
    box-shadow: 0 10px 25px rgba(59,130,246,.4); /* Bayangan */
}

/* Judul sistem */
.sidebar-header h5 {
    margin: 0;
    font-weight: 600; /* Tebal */
}

/* Role user */
.sidebar-header small {
    font-size: 12px; /* Ukuran kecil */
    color: #94a3b8; /* Warna abu */
}

/* Container menu */
.menu-list {
    padding-top: 10px; /* Jarak atas */
}

/* Link menu sidebar */
.nav-link {
    color: #cbd5e1; /* Warna teks */
    padding: 12px 20px; /* Jarak dalam */
    margin: 4px 12px; /* Jarak luar */
    border-radius: 12px; /* Sudut membulat */
    font-size: 14px; /* Ukuran teks */
    display: flex; /* Flexbox */
    align-items: center; /* Tengah vertikal */
    transition: all .3s ease; /* Animasi */
}

/* Icon menu */
.nav-link i {
    width: 22px; /* Lebar icon */
}

/* Hover menu */
.nav-link:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af); /* Background biru */
    color: #fff; /* Teks putih */
    transform: translateX(5px); /* Geser ke kanan */
}

/* Menu aktif */
.nav-link.active {
    background: linear-gradient(135deg, #3b82f6, #1e40af); /* Background aktif */
    color: #fff; /* Teks putih */
    box-shadow: inset 4px 0 0 #60a5fa; /* Garis kiri aktif */
}

/* Submenu */
.submenu {
    padding-left: 10px; /* Geser submenu */
}

/* Ukuran submenu */
.submenu .nav-link {
    font-size: 13px;
}

/* Icon panah dropdown */
.dropdown-arrow {
    margin-left: auto; /* Posisi paling kanan */
    transition: transform .3s ease; /* Animasi rotasi */
}

/* Rotasi panah saat dropdown terbuka */
.nav-link[aria-expanded="true"] .dropdown-arrow {
    transform: rotate(90deg);
}

/* Divider menu */
.nav-divider {
    padding: 12px 20px;
    font-size: 11px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ===== MODAL LOGOUT ===== */
.logout-modal {
    border-radius: 20px; /* Sudut modal */
    border: none;
}

/* Icon logout */
.logout-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%; /* Bentuk lingkaran */
    background: linear-gradient(135deg, #dc2626, #991b1b); /* Warna merah */
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: #fff;
    font-size: 28px;
}

/* Tombol logout */
.btn-logout {
    background: linear-gradient(135deg, #dc2626, #991b1b);
    border: none;
    color: #fff;
    border-radius: 12px;
    padding: 10px 22px;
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

                    <i class="fas fa-chevron-right dropdown-arrow"></i> <!-- Icon panah -->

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

                    <i class="fas fa-chevron-right dropdown-arrow"></i>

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