<?php // Membuka tag PHP

defined('BASEPATH') OR exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

class Buku extends CI_Controller { // Membuat controller Buku yang mewarisi CI_Controller

    public function __construct() // Constructor dijalankan saat controller dipanggil
    {
        parent::__construct(); // Memanggil constructor bawaan CI_Controller

        if ($this->session->userdata('logged') != 1) { // Mengecek apakah user sudah login
            redirect('login-sistem'); // Jika belum login, arahkan ke halaman login
            exit; // Menghentikan eksekusi setelah redirect
        }

        if ($this->session->userdata('role') !== 'admin') { // Mengecek apakah user adalah admin
            redirect('halaman-sistem'); // Jika bukan admin, arahkan ke halaman utama
            exit; // Menghentikan eksekusi
        }

        $this->load->model('Buku_model', 'mdl'); // Memuat model Buku_model dengan alias mdl
    }

    public function index() // Method untuk menampilkan halaman daftar buku
    {
        $data['page']   = 'back-end/form/buku'; // Menentukan view form buku
        $data['judul']  = 'Data Buku'; // Judul halaman
        $data['result'] = $this->mdl->find(); // Mengambil semua data buku dari database

        $this->load->view('back-end/layout/header', $data); // Load header
        $this->load->view('back-end/layout/navbar'); // Load navbar
        $this->load->view('back-end/layout/sidebar'); // Load sidebar
        $this->load->view('back-end/layout/content', $data); // Load content utama
        $this->load->view('back-end/layout/footer'); // Load footer
    }

    public function save() // Method untuk menyimpan data buku baru
    {
        $data = [ // Array data buku yang diambil dari form
            'kode_buku' => $this->input->post('kode_buku'), // Ambil kode buku
            'judul'     => $this->input->post('judul'), // Ambil judul buku
            'pengarang' => $this->input->post('pengarang'), // Ambil nama pengarang
            'penerbit'  => $this->input->post('penerbit'), // Ambil nama penerbit
            'tahun'     => $this->input->post('tahun'), // Ambil tahun terbit
            'stok'      => $this->input->post('stok'), // Ambil jumlah stok buku
        ];

        $insert = $this->mdl->insert($data); // Kirim data ke model untuk disimpan ke database
        echo json_encode(['status' => $insert]); // Kirim respon JSON (berhasil/gagal)
    }

    public function edit($id) // Method untuk mengambil data buku berdasarkan ID
    {
        echo json_encode($this->mdl->findById($id)); // Kirim data buku dalam bentuk JSON
    }

    public function update() // Method untuk memperbarui data buku
    {
        $id = $this->input->post('id'); // Ambil ID buku dari form

        $data = array( // Data buku yang akan diperbarui
            'kode_buku' => $this->input->post('kode_buku'), // Update kode buku
            'judul'     => $this->input->post('judul'), // Update judul
            'pengarang' => $this->input->post('pengarang'), // Update pengarang
            'penerbit'  => $this->input->post('penerbit'), // Update penerbit
            'tahun'     => $this->input->post('tahun'), // Update tahun
            'stok'      => $this->input->post('stok') // Update stok
        );

        $update = $this->mdl->update($id, $data); // Kirim data update ke model

        if ($update) { // Jika berhasil update
            echo json_encode(['status' => true]); // Kirim respon sukses
        } else {
            echo json_encode(['status' => false]); // Kirim respon gagal
        }
    }

    public function hapus($user_id) // Method untuk menghapus buku berdasarkan ID
    {
        $this->mdl->delete($user_id); // Hapus data melalui model
        echo json_encode(['status' => TRUE]); // Kirim respon sukses
    }

}