<?php // Membuka tag PHP

defined('BASEPATH') or exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

class Peminjaman extends CI_Controller // Membuat controller Peminjaman yang mewarisi CI_Controller
{

    public function __construct() // Constructor dijalankan saat controller dipanggil
    {
        parent::__construct(); // Memanggil constructor bawaan CI_Controller

        if (!$this->session->userdata('logged')) { // Mengecek apakah user sudah login
            redirect('login-sistem'); // Jika belum login, arahkan ke halaman login
        }

        $this->load->model('Peminjaman_model', 'mdl'); // Memuat model Peminjaman_model dengan alias mdl
    }

    public function index() // Method untuk menampilkan halaman peminjaman
    {
        $this->session->unset_userdata('cart_peminjaman'); // Menghapus cart peminjaman dari session saat membuka halaman

        $data = [ // Data yang dikirim ke view
            'page'          => 'back-end/form/peminjaman', // View form peminjaman
            'judul'         => 'Peminjaman Buku', // Judul halaman
            'resultBuku'    => $this->mdl->findBuku(), // Mengambil daftar buku dari model
            'resultAnggota' => $this->mdl->findAnggota() // Mengambil daftar anggota dari model
        ];

        $this->load->view('back-end/layout/header', $data); // Load header
        $this->load->view('back-end/layout/navbar'); // Load navbar
        $this->load->view('back-end/layout/sidebar'); // Load sidebar
        $this->load->view('back-end/layout/content', $data); // Load konten utama
        $this->load->view('back-end/layout/footer'); // Load footer
    }

    public function tambahBuku() // Method untuk menambahkan buku ke cart
    {
        $id = $this->input->post('id_buku'); // Mengambil ID buku dari form
        $buku = $this->db->get_where('buku', ['id' => $id])->row(); // Mengambil data buku berdasarkan ID

        if (!$buku || $buku->stok <= 0) { // Jika buku tidak ditemukan atau stok habis
            echo json_encode(['Pesan' => 'Buku tidak tersedia']); // Kirim pesan gagal
            return; // Hentikan proses
        }

        $cart = $this->session->userdata('cart_peminjaman') ?? []; // Ambil cart dari session atau buat array kosong

        if (isset($cart[$id])) { // Jika buku sudah ada di cart
            // hanya tambahkan jika stok masih mencukupi
            if ($cart[$id]['qty'] < $buku->stok) {
                $cart[$id]['qty']++;
            } else {
                echo json_encode(['Pesan' => 'Stok tidak mencukupi']);
                return;
            }
        } else {
            $cart[$id] = [ // Jika belum ada, tambahkan ke cart
                'buku_id' => $buku->id, // Simpan ID buku
                'kode' => $buku->kode_buku, // Simpan kode buku
                'judul' => $buku->judul, // Simpan judul buku
                'qty' => 1 // Set jumlah awal 1
            ];
        }

        $this->session->set_userdata('cart_peminjaman', $cart); // Simpan kembali cart ke session
        echo json_encode(['status' => true]); // Kirim respon sukses
    }

    public function viewListBuku() // Method untuk menampilkan isi cart
    {
        $cart = $this->session->userdata('cart_peminjaman'); // Ambil cart dari session
        if (!$cart) return; // Jika cart kosong, hentikan

        $no = 1; // Nomor urut
        foreach ($cart as $c) { // Loop setiap item dalam cart
            echo "
            <tr>
                <td class='text-center'>{$no}</td>
                <td>{$c['kode']}<br>{$c['judul']}</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-secondary mr-1'
                        onclick=\"ubahQty('{$c['buku_id']}',-1)\">-</button>
                    {$c['qty']}
                    <button class='btn btn-sm btn-secondary ml-1'
                        onclick=\"ubahQty('{$c['buku_id']}',1)\">+</button>
                </td>
                <td class='text-center'>
                    <button class='btn btn-danger btn-sm'
                    onclick=\"hapusBuku('{$c['buku_id']}')\">
                    Hapus</button>
                </td>
            </tr>"; // Menampilkan baris tabel buku dengan kontrol qty
            $no++; // Tambah nomor urut
        }
    }

    public function hapusBuku($id) // Method untuk menghapus buku dari cart
    {
        $cart = $this->session->userdata('cart_peminjaman'); // Ambil cart
        unset($cart[$id]); // Hapus item berdasarkan ID
        $this->session->set_userdata('cart_peminjaman', $cart); // Simpan kembali cart
        echo json_encode(['status' => true]); // Kirim respon sukses
    }

    public function ubahQty($id, $delta) // Method untuk mengubah qty buku di cart
    {
        $cart = $this->session->userdata('cart_peminjaman') ?? [];
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += (int) $delta;
            if ($cart[$id]['qty'] <= 0) { // bila qty nol atau negatif hapus
                unset($cart[$id]);
            }
            $this->session->set_userdata('cart_peminjaman', $cart);
            echo json_encode(['status' => true]);
            return;
        }
        echo json_encode(['status' => false]);
    }

    public function save() // Method untuk menyimpan transaksi peminjaman
    {
        $anggota_id = $this->session->userdata('anggota_id'); // Ambil anggota dari session

        if ($this->session->userdata('role') == 'admin') { // Jika login sebagai admin
            $anggota_id = $this->input->post('anggota_id'); // Ambil anggota dari form
        }

        $tgl_pinjam   = $this->input->post('tgl_pinjam'); // Ambil tanggal pinjam
        $tgl_kembali  = $this->input->post('tgl_kembali'); // Ambil tanggal kembali
        $cart         = $this->session->userdata('cart_peminjaman'); // Ambil cart

        if (!$anggota_id || !$tgl_pinjam || !$tgl_kembali || !$cart) { // Validasi data
            echo json_encode(['status' => false]); // Jika ada yang kosong, gagal
            return;
        }

        $this->db->trans_start(); // Memulai transaksi database

        $this->db->insert('peminjaman', [ // Insert ke tabel peminjaman
            'anggota_id' => $anggota_id,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali,
            'status'     => 'dipinjam'
        ]);

        $peminjaman_id = $this->db->insert_id(); // Ambil ID peminjaman yang baru dibuat

        foreach ($cart as $c) { // Loop setiap buku dalam cart

            $this->db->insert('peminjaman_detail', [ // Insert detail peminjaman
                'peminjaman_id' => $peminjaman_id,
                'buku_id'       => $c['buku_id'],
                'qty'           => $c['qty']
            ]);

            $this->db->set('stok', 'stok-' . $c['qty'], false) // Kurangi stok buku
                ->where('id', $c['buku_id']) // Berdasarkan ID buku
                ->update('buku'); // Update tabel buku
        }

        $this->db->trans_complete(); // Menyelesaikan transaksi

        if ($this->db->trans_status() === FALSE) { // Jika transaksi gagal
            echo json_encode(['status' => false]);
        } else {
            $this->session->unset_userdata('cart_peminjaman'); // Hapus cart setelah sukses
            echo json_encode(['status' => true]); // Kirim respon sukses
        }
    }
}