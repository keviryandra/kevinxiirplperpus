<section class="content py-4"> <!-- Section utama halaman content dengan padding vertikal -->
    <div class="container-fluid"> <!-- Container full width bootstrap -->

        <!-- ===== HEADER / HERO ===== -->
        <div class="hero-box mb-5"> <!-- Kotak hero/header utama dengan margin bawah -->
            <div class="d-flex justify-content-between align-items-center flex-wrap"> <!-- Flexbox untuk posisi teks kiri dan icon kanan -->
                <div> <!-- Wrapper teks -->
                    <h2 class="mb-2"> <!-- Judul besar dashboard -->
                        👋 Halo, <!-- Emoji sapaan -->
                        <span class="role-text"><?= ucfirst($this->session->userdata('role')) ?></span> <!-- Menampilkan role user dari session dengan huruf pertama kapital -->
                    </h2>
                    <p class="mb-0 opacity-75"> <!-- Deskripsi kecil di bawah judul -->
                        Selamat datang di Sistem Informasi Perpustakaan Digital <!-- Text welcome -->
                    </p>
                </div>
                <div class="hero-icon"> <!-- Icon besar dekorasi di sisi kanan -->
                    <i class="fa fa-book-reader"></i> <!-- Icon buku dari fontawesome -->
                </div>
            </div>
        </div>

        <!-- ===== MENU GRID ===== -->
        <div class="row g-4"> <!-- Grid bootstrap dengan gap antar kolom -->

            <?php if ($this->session->userdata('role') == 'admin') : ?> <!-- Kondisi jika role user adalah admin -->

            <div class="col-lg-4 col-md-6"> <!-- Kolom grid responsive -->
                <a href="<?= base_url('data-anggota') ?>" class="menu-link"> <!-- Link menuju halaman data anggota -->
                    <div class="glass-card"> <!-- Card menu dengan efek glass -->
                        <div class="menu-icon bg-blue"> <!-- Icon menu dengan background biru -->
                            <i class="fa fa-users"></i> <!-- Icon users -->
                        </div>
                        <h5>Kelola Anggota</h5> <!-- Judul menu -->
                        <p>Manajemen & pengelolaan data anggota perpustakaan</p> <!-- Deskripsi menu -->
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6"> <!-- Kolom grid kedua -->
                <a href="<?= base_url('data-buku') ?>" class="menu-link"> <!-- Link menuju halaman data buku -->
                    <div class="glass-card"> <!-- Card menu -->
                        <div class="menu-icon bg-green"> <!-- Icon menu dengan background hijau -->
                            <i class="fa fa-book"></i> <!-- Icon buku -->
                        </div>
                        <h5>Kelola Buku</h5> <!-- Judul menu -->
                        <p>Kelola koleksi buku & stok perpustakaan</p> <!-- Deskripsi menu -->
                    </div>
                </a>
            </div>

            <?php endif; ?> <!-- Penutup kondisi admin -->

            <div class="col-lg-4 col-md-6"> <!-- Kolom grid menu transaksi -->
                <a href="<?= base_url('data-peminjaman') ?>" class="menu-link"> <!-- Link menuju halaman transaksi peminjaman -->
                    <div class="glass-card"> <!-- Card menu -->
                        <div class="menu-icon bg-red"> <!-- Icon menu dengan background merah -->
                            <i class="fa fa-exchange-alt"></i> <!-- Icon transaksi -->
                        </div>
                        <h5>Transaksi</h5> <!-- Judul menu -->
                        <p>Peminjaman & pengembalian buku anggota</p> <!-- Deskripsi menu -->
                    </div>
                </a>
            </div>

        </div> <!-- Penutup grid row -->
    </div> <!-- Penutup container -->
</section> <!-- Penutup section content -->

<style> <!-- Mulai CSS styling -->

/* ===== BODY BACKGROUND DARK ===== */
body { /* Styling body halaman */
    background: radial-gradient(circle at top left,#0f172a,#020617); /* Background gradasi gelap */
    color: #e2e8f0; /* Warna teks default */
}

/* ===== HERO BOX ===== */
.hero-box { /* Styling box header */
    background: linear-gradient(135deg,#2563eb,#1e40af); /* Background gradasi biru */
    padding: 40px; /* Padding dalam box */
    border-radius: 20px; /* Membuat sudut melengkung */
    color: white; /* Warna teks putih */
    position: relative; /* Posisi relatif untuk elemen dalamnya */
    overflow: hidden; /* Menyembunyikan overflow */
    box-shadow: 0 20px 40px rgba(0,0,0,.4); /* Bayangan box */
}

.hero-icon { /* Styling icon hero */
    font-size: 90px; /* Ukuran icon besar */
    opacity: .15; /* Transparansi icon */
}

.role-text { /* Styling teks role */
    color: #fde047; /* Warna kuning */
    font-weight: 700; /* Tebal */
}

/* ===== MENU LINK ===== */
.menu-link { /* Styling link menu */
    text-decoration: none !important; /* Menghilangkan garis bawah link */
}

/* ===== GLASS CARD ===== */
.glass-card { /* Styling card menu */
    background: rgba(255,255,255,.05); /* Background transparan */
    backdrop-filter: blur(12px); /* Efek blur glass */
    border-radius: 20px; /* Sudut card */
    padding: 30px; /* Padding dalam card */
    height: 100%; /* Tinggi penuh */
    transition: .4s ease; /* Animasi transisi */
    border: 1px solid rgba(255,255,255,.08); /* Border transparan */
    box-shadow: 0 15px 30px rgba(0,0,0,.3); /* Bayangan card */
}

.glass-card:hover { /* Efek hover card */
    transform: translateY(-12px); /* Card naik saat hover */
    box-shadow: 0 25px 50px rgba(37,99,235,.4); /* Bayangan lebih kuat */
    border-color: rgba(37,99,235,.4); /* Border berubah warna */
}

/* ===== ICON STYLE ===== */
.menu-icon { /* Styling icon menu */
    width: 75px; /* Lebar icon box */
    height: 75px; /* Tinggi icon box */
    border-radius: 18px; /* Sudut icon */
    display: flex; /* Flexbox */
    align-items: center; /* Tengah vertikal */
    justify-content: center; /* Tengah horizontal */
    font-size: 28px; /* Ukuran icon */
    color: white; /* Warna icon */
    margin-bottom: 20px; /* Jarak bawah */
}

/* COLOR VARIANTS */
.bg-blue { /* Background biru */
    background: linear-gradient(135deg,#3b82f6,#2563eb);
}
.bg-green { /* Background hijau */
    background: linear-gradient(135deg,#22c55e,#16a34a);
}
.bg-red { /* Background merah */
    background: linear-gradient(135deg,#ef4444,#dc2626);
}

/* TEXT */
.glass-card h5 { /* Styling judul card */
    font-weight: 600; /* Tebal */
    margin-bottom: 10px; /* Jarak bawah */
}

.glass-card p { /* Styling deskripsi card */
    font-size: 14px; /* Ukuran teks */
    opacity: .7; /* Transparansi teks */
}

/* RESPONSIVE */
@media(max-width:768px){ /* CSS untuk layar kecil */
    .hero-box{ /* Hero box */
        text-align:center; /* Teks tengah */
    }
    .hero-icon{ /* Icon hero */
        display:none; /* Icon disembunyikan di mobile */
    }
}

</style> <!-- Penutup CSS -->