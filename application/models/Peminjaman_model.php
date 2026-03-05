<?php // Tag pembuka PHP
defined('BASEPATH') or exit('No direct script access allowed'); // Cegah akses langsung file

// Model Peminjaman_model // Nama model
// Digunakan untuk operasi CRUD tabel peminjaman

class Peminjaman_model extends CI_Model // Membuat model turunan CI_Model
{ // Awal class

    function findAnggota() // Ambil daftar anggota yang aktif
    { // Awal function
        $this->db->select("anggota.*, users.nama"); // Pilih semua kolom anggota + nama dari users
        $this->db->from('anggota'); // Dari tabel anggota
        $this->db->join("users", "users.id = anggota.user_id"); // Join ke tabel users
        $this->db->where('anggota.status', 'aktif'); // Hanya anggota yang statusnya aktif
        $this->db->order_by('users.id', 'ASC'); // Urutkan berdasarkan id users ascending

        return $this->db->get()->result(); // Eksekusi dan kembalikan hasil banyak data
    } // Tutup function

    function findBuku() // Ambil semua data buku
    { // Awal function
        return $this->db->get('buku')->result(); // Ambil semua buku dan kembalikan sebagai array object
    } // Tutup function

    function getPeminjaman() // Ambil data peminjaman
    { // Awal function
        $this->db->select("peminjaman.*, anggota.nis, anggota.kelas, users.nama"); // Pilih kolom yang dibutuhkan
        $this->db->from('peminjaman'); // Dari tabel peminjaman
        $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id'); // Join ke tabel anggota
        $this->db->join('users', 'users.id = anggota.user_id'); // Join ke tabel users

        if ($this->session->userdata('role') == 'siswa') { // Jika login sebagai siswa
            $this->db->where('users.id', $this->session->userdata('id_user')); // Tampilkan hanya data miliknya
        } // Tutup filter siswa

        $this->db->order_by('peminjaman.id', 'DESC'); // Urutkan dari yang terbaru

        return $this->db->get()->result(); // Eksekusi query dan kembalikan hasil
    } // Tutup function

    function simpan_data_peminjaman($data) // Simpan data ke tabel peminjaman
    { // Awal function
        $this->db->insert('peminjaman', $data); // Insert ke tabel peminjaman
        return $this->db->insert_id(); // Kembalikan id peminjaman yang baru dibuat
    } // Tutup function

    function simpan_data_peminjaman_detail($data) // Simpan detail peminjaman
    { // Awal function
        return $this->db->insert('peminjaman_detail', $data); // Insert ke tabel peminjaman_detail
    } // Tutup function

    function delete($peminjaman_id) // Hapus data peminjaman berdasarkan id
    { // Awal function
        $this->db->trans_start(); // Mulai transaksi database

        $this->db->where('peminjaman_id', $peminjaman_id); // Filter detail berdasarkan peminjaman_id
        $this->db->delete('peminjaman_detail'); // Hapus data detail dulu (child)

        $this->db->where('id', $peminjaman_id); // Filter tabel peminjaman berdasarkan id
        $this->db->delete('peminjaman'); // Hapus data peminjaman (parent)

        $this->db->trans_complete(); // Selesaikan transaksi

        return $this->db->trans_status(); // Kembalikan status transaksi (true/false)
    } // Tutup function

} // Tutup class