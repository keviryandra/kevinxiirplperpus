<?php // Tag pembuka PHP
defined('BASEPATH') or exit('No direct script access allowed'); // Cegah akses langsung file

// Model Riwayat_model // Nama model
// Digunakan untuk query riwayat peminjaman & pengembalian

class Riwayat_model extends CI_Model // Membuat model turunan CI_Model
{ // Awal class

    public function findPeminjaman() // Ambil semua data riwayat peminjaman
    { // Awal method
        // pilih kolom yang dibutuhkan (tanpa komentar dalam string SQL)
        $this->db->select('peminjaman.id, '
            . 'peminjaman.tgl_pinjam, '
            . 'peminjaman.tgl_kembali, '
            . 'peminjaman.status, '
            . 'anggota.nis, '
            . 'anggota.kelas, '
            . 'users.nama, '
            . 'pengembalian.denda as denda');
        // Tutup select

        $this->db->from('peminjaman'); // Dari tabel peminjaman
        $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id'); // Join tabel anggota
        $this->db->join('users', 'users.id = anggota.user_id'); // Join tabel users
        $this->db->join('pengembalian', 'pengembalian.peminjaman_id = peminjaman.id', 'left'); // Left join pengembalian

        if ($this->session->userdata('role') != 'admin') { // Jika bukan admin
            $this->db->where('users.id', $this->session->userdata('id_user')); // Batasi hanya data milik sendiri
        } // Tutup filter role

        $this->db->order_by('peminjaman.id', 'DESC'); // Urutkan dari terbaru

        return $this->db->get()->result(); // Eksekusi query dan kembalikan banyak data
    } // Tutup method

    public function findPeminjamanById($id) // Ambil 1 riwayat berdasarkan id
    { // Awal method
        // pilih kolom yang dibutuhkan
        $this->db->select('peminjaman.id, '
            . 'peminjaman.tgl_pinjam, '
            . 'peminjaman.tgl_kembali, '
            . 'peminjaman.status, '
            . 'anggota.nis, '
            . 'anggota.kelas, '
            . 'users.nama');
        // Tutup select

        $this->db->from('peminjaman'); // Dari tabel peminjaman
        $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id'); // Join tabel anggota
        $this->db->join('users', 'users.id = anggota.user_id'); // Join tabel users
        $this->db->where('peminjaman.id', $id); // Filter berdasarkan id peminjaman

        return $this->db->get()->row(); // Eksekusi query dan ambil 1 baris
    } // Tutup method

    public function findPeminjamanDetail($id) // Ambil detail buku dari peminjaman tertentu
    { // Awal method
        $this->db->select(" // Pilih kolom detail
            peminjaman_detail.*, // Semua kolom detail
            buku.kode_buku, // Kode buku
            buku.judul, // Judul buku
            buku.pengarang, // Pengarang buku
            buku.penerbit // Penerbit buku
        "); // Tutup select

        $this->db->from('peminjaman_detail'); // Dari tabel peminjaman_detail
        $this->db->join('buku', 'buku.id = peminjaman_detail.buku_id'); // Join tabel buku
        $this->db->where('peminjaman_detail.peminjaman_id', $id); // Filter berdasarkan id peminjaman
        $this->db->order_by('peminjaman_detail.id', 'ASC'); // Urutkan detail berdasarkan id ascending

        return $this->db->get()->result(); // Eksekusi query dan kembalikan banyak data
    } // Tutup method

} // Tutup class