<?php
defined('BASEPATH') or exit('No direct script access allowed'); // Cegah akses langsung file

// Controller Pengembalian
// Mengatur proses pengembalian buku dan perhitungan denda

class Pengembalian extends CI_Controller
{
    public function __construct() // Constructor otomatis saat controller dipanggil
    {
        parent::__construct(); // Panggil constructor bawaan CI

        if ($this->session->userdata('logged') != TRUE) { // Cek apakah user sudah login
            redirect('login-sistem'); // Jika belum login, arahkan ke login
        }

        $this->load->model('Pengembalian_model', 'mdl'); // Load model dengan alias mdl
    }

    public function index() // Menampilkan halaman pengembalian / riwayat
    {
        if ($this->session->userdata('role') === 'siswa') { // Jika role siswa
            $this->load->model('Riwayat_model', 'riwayat'); // Load model riwayat
            $data['page'] = 'back-end/form/riwayat'; // View riwayat siswa
            $data['judul'] = 'Riwayat Peminjaman Saya'; // Judul halaman
            $data['resultPeminjaman'] = $this->riwayat->findPeminjaman(); // Ambil data riwayat
        } else { // Jika admin
            $data['page'] = 'back-end/form/pengembalian'; // View pengembalian
            $data['judul'] = 'Data Pengembalian'; // Judul halaman
            $data['resultPeminjaman'] = $this->mdl->findPeminjaman(); // Ambil data peminjaman
        }

        // Load layout
        $this->load->view('back-end/layout/header', $data);
        $this->load->view('back-end/layout/navbar');
        $this->load->view('back-end/layout/sidebar');
        $this->load->view('back-end/layout/content', $data);
        $this->load->view('back-end/layout/footer');
    }

    public function peminjaman($id) // Ambil 1 data peminjaman berdasarkan ID
    {
        $row = $this->mdl->findPeminjamanById($id); // Query ke model
        echo json_encode($row); // Kirim dalam bentuk JSON
    }

    public function viewDetailPeminjaman($id) // Tampilkan detail buku yang dipinjam
    {
        $detail = $this->mdl->findPeminjamanDetail($id); // Ambil detail dari model

        $no = 1; // Nomor urut
        foreach ($detail as $rs) { // Loop setiap buku
            echo "
            <tr>
                <td class='text-center'>{$no}</td>
                <td>
                    {$rs->kode_buku}<br>
                    Judul: {$rs->judul}<br>
                    Pengarang: {$rs->pengarang}<br>
                    Penerbit: {$rs->penerbit}
                </td>
                <td class='text-center'>{$rs->qty}</td>
            </tr>
            "; // Tampilkan dalam bentuk tabel
            $no++; // Tambah nomor urut
        }
    }

    public function save() // Proses simpan pengembalian
    {
        $peminjaman_id    = $this->input->post('peminjaman_id'); // Ambil ID peminjaman
        $tgl_pengembalian = $this->input->post('tgl_pengembalian'); // Ambil tanggal kembali

        $denda_per_hari = 5000; // Tarif denda per hari
        $denda = 0; // Default denda 0

        if (!$peminjaman_id) { // Jika ID tidak ada
            echo json_encode(['status' => false]); // Gagal
            return;
        }

        // Ambil data peminjaman untuk cek jatuh tempo
        $peminjaman = $this->db->get_where('peminjaman', ['id' => $peminjaman_id])->row();

        if ($peminjaman && $tgl_pengembalian) { // Jika data valid
            $jatuhTempo = new DateTime($peminjaman->tgl_kembali); // Tanggal batas kembali
            $dikembalikan = new DateTime($tgl_pengembalian); // Tanggal dikembalikan

            if ($dikembalikan > $jatuhTempo) { // Jika terlambat
                $selisih = $jatuhTempo->diff($dikembalikan)->days; // Hitung selisih hari
                $denda = $selisih * $denda_per_hari; // Total denda
            }
        }

        // Data yang akan disimpan ke tabel pengembalian
        $data_pengembalian = [
            'peminjaman_id'    => $peminjaman_id,
            'tgl_pengembalian' => $tgl_pengembalian,
            'denda'            => $denda
        ];

        $this->db->insert('pengembalian', $data_pengembalian); // Insert data pengembalian

        // Update status peminjaman jadi dikembalikan
        $this->db->where('id', $peminjaman_id);
        $this->db->update('peminjaman', [
            'status' => 'dikembalikan'
        ]);

        // Ambil detail buku yang dipinjam
        $detail = $this->mdl->findPeminjamanDetail($peminjaman_id);

        foreach ($detail as $rs) { // Loop setiap buku
            $this->db->set('stok', 'stok + ' . $rs->qty, FALSE); // Tambah kembali stok
            $this->db->where('id', $rs->buku_id);
            $this->db->update('buku');
        }

        echo json_encode(['status' => true]); // Kirim respon sukses
    }
}