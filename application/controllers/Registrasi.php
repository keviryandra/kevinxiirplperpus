<?php // Tag pembuka PHP
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

class Registrasi extends CI_Controller // Membuat controller Registrasi
{ // Awal class

    public function __construct() // Constructor (otomatis jalan pertama)
    { // Awal constructor
        parent::__construct(); // Panggil constructor bawaan CI
        $this->load->database(); // Load database
    } // Tutup constructor

    public function index() // Method default untuk tampilkan form
    { // Awal method index
        $this->load->view('back-end/form/registrasi'); // Load view form registrasi
    } // Tutup method index

    public function save() // Method untuk proses simpan data
    { // Awal method save

        $username = $this->input->post('username', true); // Ambil username (XSS filter aktif)
        $password = $this->input->post('password'); // Ambil password, tidak perlu XSS karena akan di-hash
        $nama     = $this->input->post('nm_siswa', true); // Ambil nama siswa
        $nis      = $this->input->post('nis', true); // Ambil NIS
        $kelas    = $this->input->post('kelas', true); // Ambil kelas
        $alamat   = $this->input->post('alamat', true); // Ambil alamat

        // ================= VALIDASI INPUT =================
        // Pastikan semua kolom wajib terisi, berikan pesan yang jelas
        if (!$username || !$password || !$nama || !$nis || !$kelas || !$alamat) {
            // tipe konten json agar AJAX mudah diproses
            $this->output->set_content_type('application/json');
            echo json_encode([
                'status' => false,
                'msg'    => 'Semua kolom harus diisi' // Pesan error generik
            ]);
            return;
        }

        // ================= CEK USERNAME =================
        $cek = $this->db->get_where('users', [ // Query cek username
            'username' => $username // Kondisi where username
        ])->row(); // Ambil 1 baris hasil

        if ($cek) { // Jika username sudah ada
            echo json_encode([ // Kirim response JSON
                'status' => false, // Status gagal
                'msg' => 'Username sudah digunakan' // Pesan error
            ]); // Tutup JSON
            return; // Hentikan proses
        } // Tutup cek username

        // ================= MULAI TRANSAKSI =================
        $this->db->trans_start(); // Mulai transaksi database

        // ================= INSERT USERS =================
        $dataUser = [ // Siapkan data user
            'nama'     => $nama, // Isi nama
            'username' => $username, // Isi username
            'password' => password_hash($password, PASSWORD_DEFAULT), // Hash password agar aman
            'role'     => 'siswa' // Set role siswa
        ]; // Tutup array data user

        $this->db->insert('users', $dataUser); // Insert ke tabel users
        $id_user = $this->db->insert_id(); // Ambil ID user yang baru dibuat

        // ================= INSERT ANGGOTA =================
        $dataAnggota = [ // Siapkan data anggota
            'user_id' => $id_user, // Relasi ke tabel users
            'nis'     => $nis, // sudah diambil di atas
            'kelas'   => $kelas,
            'alamat'  => $alamat,
            'status'  => 'aktif' // Status default aktif
        ]; // Tutup array anggota

        $this->db->insert('anggota', $dataAnggota); // Insert ke tabel anggota

        $this->db->trans_complete(); // Selesaikan transaksi

        // ================= CEK STATUS TRANSAKSI =================
        $this->output->set_content_type('application/json');
        if ($this->db->trans_status() === FALSE) { // Jika transaksi gagal
            echo json_encode([
                'status' => false,
                'msg'    => 'Registrasi gagal, silakan coba lagi' // Pesan gagal
            ]);
        } else { // Jika transaksi berhasil
            echo json_encode([
                'status' => true,
                'msg'    => 'Registrasi berhasil'
            ]);
        } // Tutup pengecekan transaksi

    } // Tutup method save

} // Tutup class