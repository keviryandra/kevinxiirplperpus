<?php
defined('BASEPATH') OR exit('No direct script access allowed'); 
// Mencegah file diakses langsung lewat URL tanpa lewat CodeIgniter

class Peminjaman_model extends CI_Model
// Membuat class model bernama Peminjaman_model
// extends CI_Model artinya class ini mewarisi fungsi database bawaan CodeIgniter
{
    public function getPeminjamanAktif()
    // Membuat function untuk mengambil data peminjaman yang statusnya masih "dipinjam"
    {
        $this->db->select(
            "peminjaman.*, 
             users.nama, 
             anggota.nis, 
             anggota.kelas"
        );
        // SELECT kolom:
        // peminjaman.*  = semua kolom dari tabel peminjaman
        // users.nama    = ambil nama dari tabel users
        // anggota.nis   = ambil nis dari tabel anggota
        // anggota.kelas = ambil kelas dari tabel anggota

        $this->db->from('peminjaman');
        // FROM peminjaman
        // Tabel utama yang akan diambil datanya

        $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id');
        // JOIN tabel anggota
        // Menghubungkan anggota.id dengan peminjaman.anggota_id

        $this->db->join('users', 'users.id = anggota.user_id');
        // JOIN tabel users
        // Menghubungkan users.id dengan anggota.user_id

        $this->db->where('peminjaman.status', 'dipinjam');
        // WHERE status = 'dipinjam'
        // Artinya hanya ambil data yang belum dikembalikan

        $this->db->order_by('peminjaman.id', 'DESC');
        // ORDER BY id DESC
        // Urutkan dari ID terbesar (data terbaru dulu)

        return $this->db->get()->result();
        // Jalankan query
        // get() = eksekusi query
        // result() = ambil semua hasil dalam bentuk array object
    }
}