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

<style> <!-- Mulai CSS styling dashboard modern baru -->

/* ===== BACKGROUND HALAMAN SISTEM ===== */
body { /* Mengatur background halaman agar terlihat bersih */
    background:#f1f5f9 !important; /* Background abu terang */
    color:#0f172a !important; /* Warna teks utama */
}

/* ===== HERO BOX HEADER DASHBOARD ===== */
.hero-box { /* Mengatur box sambutan dashboard */
    background:white !important; /* Background putih */
    border-radius:18px !important; /* Sudut membulat */
    padding:35px !important; /* Jarak dalam box */
    border-left:6px solid #3b82f6 !important; /* Garis aksen biru di kiri */
    box-shadow:0 10px 25px rgba(0,0,0,.08) !important; /* Bayangan halus */
}

/* ===== ICON HERO ===== */
.hero-icon { /* Icon dekorasi header */
    font-size:70px !important; /* Ukuran icon */
    color:#3b82f6 !important; /* Warna icon */
    opacity:.15 !important; /* Transparansi */
}

/* ===== TEKS ROLE USER ===== */
.role-text { /* Menyorot teks role user */
    color:#2563eb !important; /* Warna biru */
    font-weight:700 !important; /* Tebal */
}

/* ===== LINK MENU ===== */
.menu-link { /* Menghilangkan garis bawah link */
    text-decoration:none !important;
}

/* ===== CARD MENU MODEL BARU ===== */
.glass-card { /* Mengatur card menu dashboard */
    display:flex !important; /* Flexbox */
    align-items:center !important; /* Tengah vertikal */
    gap:20px !important; /* Jarak icon dan teks */
    background:white !important; /* Background putih */
    border-radius:18px !important; /* Sudut membulat */
    padding:25px !important; /* Padding */
    height:100% !important;
    transition:.35s !important; /* Animasi hover */
    border:1px solid #e2e8f0 !important; /* Border tipis */
}

/* ===== HOVER CARD ===== */
.glass-card:hover { /* Efek saat card disentuh */
    transform:translateY(-6px) !important; /* Card naik */
    box-shadow:0 15px 35px rgba(0,0,0,.12) !important; /* Bayangan lebih kuat */
}

/* ===== ICON MENU ===== */
.menu-icon { /* Container icon menu */
    width:65px !important;
    height:65px !important;
    border-radius:14px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    font-size:24px !important;
    color:white !important;
    flex-shrink:0 !important;
}

/* ===== WARNA ICON MENU ===== */
.bg-blue { /* Icon anggota */
    background:linear-gradient(135deg,#3b82f6,#2563eb) !important;
}

.bg-green { /* Icon buku */
    background:linear-gradient(135deg,#22c55e,#15803d) !important;
}

.bg-red { /* Icon transaksi */
    background:linear-gradient(135deg,#ef4444,#b91c1c) !important;
}

/* ===== JUDUL MENU ===== */
.glass-card h5 { /* Styling judul menu */
    margin:0 !important;
    font-weight:600 !important;
    font-size:17px !important;
}

/* ===== DESKRIPSI MENU ===== */
.glass-card p { /* Styling deskripsi menu */
    margin:3px 0 0 0 !important;
    font-size:14px !important;
    color:#64748b !important;
}

/* ===== RESPONSIVE MOBILE ===== */
@media(max-width:768px){ /* Tampilan mobile */
    
    .glass-card { /* Card menu */
        flex-direction:column !important; /* Icon di atas */
        text-align:center !important; /* Teks tengah */
    }

    .hero-icon { /* Icon hero */
        display:none !important; /* Disembunyikan */
    }

}

</style> <!-- Penutup CSS -->