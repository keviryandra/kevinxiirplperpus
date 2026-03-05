<?php // Tag pembuka PHP
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Model Buku_model // Nama model
// Digunakan untuk mengelola data tabel buku (CRUD)

class Buku_model extends CI_Model { // Membuat model turunan CI_Model

    private $table = 'buku'; // Nama tabel disimpan dalam properti

    public function insert($data) // Method untuk insert data buku
    { // Awal method
        return $this->db->insert($this->table, $data); // Insert ke tabel buku dan kembalikan status
    } // Tutup method

    public function find() // Ambil semua data buku
    { // Awal method
        return $this->db // Gunakan query builder
            ->order_by('kode_buku', 'ASC') // Urutkan berdasarkan kode_buku ascending
            ->get($this->table) // Ambil data dari tabel buku
            ->result(); // Kembalikan dalam bentuk array object
    } // Tutup method

    public function findById($id) // Ambil 1 data buku berdasarkan id
    { // Awal method
        return $this->db // Gunakan query builder
            ->get_where($this->table, ['id' => $id]) // Filter berdasarkan id
            ->row(); // Ambil 1 baris hasil
    } // Tutup method

    public function update($id, $data) // Update data buku berdasarkan id
    { // Awal method
        return $this->db // Gunakan query builder
            ->where('id', $id) // Tentukan id yang akan diupdate
            ->update($this->table, $data); // Jalankan update dan kembalikan status
    } // Tutup method

    public function delete($id) // Hapus data buku berdasarkan id
    { // Awal method
        return $this->db // Gunakan query builder
            ->where('id', $id) // Tentukan id yang akan dihapus
            ->delete($this->table); // Jalankan delete dan kembalikan status
    } // Tutup method

} // Tutup class