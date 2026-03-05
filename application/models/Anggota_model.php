<?php // Tag pembuka PHP
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Model Anggota_model // Nama model
// Interaksi dengan tabel 'anggota' dan 'users' // Digunakan untuk operasi database

class Anggota_model extends CI_Model // Membuat model turunan CI_Model
{ // Awal class

    function simpan_data($data) // Function untuk simpan ke tabel users
    { // Awal function
        $this->db->insert('users', $data); // Insert data ke tabel users
        return $this->db->insert_id(); // Kembalikan ID terakhir yang dibuat
    } // Tutup function

    function simpan_data_anggota($data) // Function untuk simpan ke tabel anggota
    { // Awal function
        $query = $this->db->insert('anggota', $data); // Insert ke tabel anggota
        return $query; // Kembalikan status query (true/false)
    } // Tutup function

    function find() // Ambil semua data anggota
    { // Awal function
        $this->db->select("anggota.*, users.nama"); // Pilih semua kolom anggota + nama dari users
        $this->db->from('anggota'); // Dari tabel anggota
        $this->db->join("users", "users.id = anggota.user_id"); // Join tabel users berdasarkan relasi
        $this->db->order_by('users.id', 'ASC'); // Urutkan berdasarkan id users ascending

        $query = $this->db->get()->result(); // Eksekusi query dan ambil banyak data (array object)
        return $query; // Kembalikan hasil
    } // Tutup function

    function findById($id) // Ambil 1 data berdasarkan id anggota
    { // Awal function
        $this->db->select("anggota.*, users.nama, users.username"); // Pilih kolom tambahan username
        $this->db->from('anggota'); // Dari tabel anggota
        $this->db->join("users", "users.id = anggota.user_id"); // Join tabel users
        $this->db->where('anggota.id', $id); // Filter berdasarkan id anggota
        $this->db->order_by('users.id', 'ASC'); // Urutkan id users ascending

        $query = $this->db->get()->row(); // Ambil 1 baris hasil
        return $query; // Kembalikan data
    } // Tutup function

    function update_user($id, $data) // Update data pada tabel users
    { // Awal function
        $this->db->where('id', $id); // Tentukan id user yang akan diupdate
        $query = $this->db->update('users', $data); // Jalankan update tabel users

        return $query; // Kembalikan status update (true/false)
    } // Tutup function

    function update_anggota($id, $data) // Update data pada tabel anggota
    { // Awal function
        $this->db->where('id', $id); // Tentukan id anggota yang akan diupdate
        $query = $this->db->update('anggota', $data); // Jalankan update tabel anggota

        return $query; // Kembalikan status update (true/false)
    } // Tutup function

    function delete($user_id) // Hapus data berdasarkan user_id
    { // Awal function
        $this->db->trans_start(); // Mulai transaksi database

        $this->db->where('user_id', $user_id); // Filter anggota berdasarkan user_id
        $this->db->delete('anggota'); // Hapus data anggota (child dulu)

        $this->db->where('id', $user_id); // Filter users berdasarkan id
        $this->db->delete('users'); // Hapus data users (parent)

        $this->db->trans_complete(); // Selesaikan transaksi

        return $this->db->trans_status(); // Kembalikan status transaksi (true/false)
    } // Tutup function

} // Tutup class