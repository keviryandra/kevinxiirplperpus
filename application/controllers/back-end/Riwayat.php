<?php
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Controller Riwayat
// Menampilkan riwayat peminjaman dan mengelola denda

class Riwayat extends CI_Controller
{
    public function __construct() // Constructor dijalankan saat controller dipanggil
    {
        parent::__construct(); // Panggil constructor bawaan CI

        if ($this->session->userdata('logged') != 1) { // Cek apakah user sudah login
            redirect(site_url('login-sistem')); // Jika belum login, arahkan ke login
            exit; // Hentikan proses
        }

        $this->load->model('Riwayat_model', 'mdl'); // Load model dengan alias mdl
    }

    public function index() // Menampilkan halaman riwayat peminjaman
    {
        $data['judul'] = 'Riwayat Peminjaman'; // Judul halaman
        $data['page']  = 'back-end/form/riwayat'; // View riwayat
        $data['resultPeminjaman'] = $this->mdl->findPeminjaman(); // Ambil data dari model

        // Load layout
        $this->load->view('back-end/layout/header', $data);
        $this->load->view('back-end/layout/navbar');
        $this->load->view('back-end/layout/sidebar');
        $this->load->view('back-end/layout/content', $data);
        $this->load->view('back-end/layout/footer');
    }

    public function viewBuku($id) // Menampilkan detail buku dari satu peminjaman
    {
        // Ambil data detail peminjaman
        $peminjamanDetail = $this->mdl->findPeminjamanDetail($id);

        if ($peminjamanDetail) { // Jika data ada
            $no = 1; // Nomor urut
            foreach ($peminjamanDetail as $rs) { // Loop setiap buku
                echo '
                    <tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td>
                            <strong>' . $rs->kode_buku . '</strong><br>
                            <strong>Judul:</strong> ' . $rs->judul . '<br>
                            <strong>Pengarang:</strong> ' . $rs->pengarang . '<br>
                            <strong>Penerbit:</strong> ' . $rs->penerbit . '
                        </td>
                        <td class="text-center">' . $rs->qty . '</td>
                    </tr>
                '; // Tampilkan dalam bentuk tabel
            }
        } else {
            echo '<tr><td colspan="3" class="text-center">Tidak ada data</td></tr>';
        }
    }

    public function clearDenda($peminjaman_id) // Menghapus denda (khusus admin)
    {
        if ($this->session->userdata('role') !== 'admin') { // Cek apakah admin
            echo json_encode(['status' => false, 'msg' => 'Unauthorized']); // Jika bukan admin
            return;
        }

        // Set denda menjadi 0 pada tabel pengembalian
        $this->db->where('peminjaman_id', $peminjaman_id)
                 ->update('pengembalian', ['denda' => 0]);

        echo json_encode(['status' => true]); // Kirim respon sukses
    }
}