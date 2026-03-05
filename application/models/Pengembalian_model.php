<?php // Tag pembuka PHP
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Model Pengembalian_model // Nama model
// Digunakan untuk logika database tabel pengembalian

class Pengembalian_model extends CI_Model { // Membuat model turunan CI_Model

    public function findPeminjaman() // Ambil data peminjaman yang masih dipinjam
    { // Awal method
        $this->db->select("peminjaman.*, anggota.nis, anggota.kelas, users.nama"); // Pilih kolom yang dibutuhkan
        $this->db->from('peminjaman'); // Dari tabel peminjaman
        $this->db->join("anggota", "anggota.id = peminjaman.anggota_id"); // Join tabel anggota
        $this->db->join("users", "users.id = anggota.user_id"); // Join tabel users
        $this->db->where('peminjaman.status', 'dipinjam'); // Hanya yang statusnya masih dipinjam

        if ( // Jika login sebagai siswa
            $this->session->userdata('role') === 'siswa' && // Cek role siswa
            $this->session->userdata('id_user') // Pastikan ada id_user di session
        ) { // Awal blok filter siswa
            $this->db->where('users.id', $this->session->userdata('id_user')); // Tampilkan hanya data milik siswa tersebut
        } // Tutup blok filter siswa

        $this->db->order_by('peminjaman.id', 'DESC'); // Urutkan dari yang terbaru
        return $this->db->get()->result(); // Eksekusi query dan kembalikan banyak data
    } // Tutup method

    public function findPeminjamanById($id) // Ambil 1 data peminjaman berdasarkan id
    { // Awal method
        $this->db->select("peminjaman.*, anggota.nis, anggota.kelas, users.nama"); // Pilih kolom yang dibutuhkan
        $this->db->from('peminjaman'); // Dari tabel peminjaman
        $this->db->join("anggota", "anggota.id = peminjaman.anggota_id"); // Join tabel anggota
        $this->db->join("users", "users.id = anggota.user_id"); // Join tabel users
        $this->db->where('peminjaman.id', $id); // Filter berdasarkan id peminjaman

        if ( // Jika login sebagai siswa
            $this->session->userdata('role') === 'siswa' && // Cek role siswa
            $this->session->userdata('id_user') // Pastikan ada id_user
        ) { // Awal blok filter siswa
            $this->db->where('users.id', $this->session->userdata('id_user')); // Batasi hanya milik siswa itu
        } // Tutup blok filter siswa

        return $this->db->get()->row(); // Eksekusi query dan ambil 1 baris data
    } // Tutup method

    public function findPeminjamanDetail($id) // Ambil detail buku dari peminjaman
    { // Awal method
        $this->db->select("peminjaman_detail.*, buku.kode_buku, buku.judul, buku.pengarang, buku.penerbit"); // Pilih detail + info buku
        $this->db->from('peminjaman_detail'); // Dari tabel peminjaman_detail
        $this->db->join("buku", "buku.id = peminjaman_detail.buku_id"); // Join tabel buku
        $this->db->where('peminjaman_detail.peminjaman_id', $id); // Filter berdasarkan id peminjaman

        return $this->db->get()->result(); // Eksekusi query dan kembalikan banyak data
    } // Tutup method

    public function simpan_data($data) // Simpan data ke tabel pengembalian
    { // Awal method
        return $this->db->insert('pengembalian', $data); // Insert ke tabel pengembalian dan kembalikan status
    } // Tutup method

} // Tutup class