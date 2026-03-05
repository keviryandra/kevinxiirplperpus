<?php
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Controller User
// Mengelola data user sistem (admin, login, dll.)

class User extends CI_Controller
{
    public function index() // Method default saat /user diakses
    {
        echo "User controller OK"; // Tes apakah controller berjalan
    }

    public function create_admin() // Membuat akun admin default
    {
        $data = [
            'nama'     => 'admin', // Nama admin
            'username' => 'admin', // Username login
            'password' => password_hash('admin123', PASSWORD_DEFAULT), // Password di-hash agar aman
            'role'     => 'admin' // Role sebagai admin
        ];

        $this->db->insert('users', $data); // Insert ke tabel users

        echo "ADMIN BERHASIL DIBUAT"; // Notifikasi berhasil
    }
}