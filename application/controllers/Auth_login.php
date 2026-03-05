<?php
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Controller Auth_login
// Mengatur proses login dan logout user

class Auth_login extends CI_Controller
{
    public function index() // Menampilkan halaman login
    {
        if ($this->session->userdata('logged') == TRUE) { // Jika sudah login
            redirect('halaman-sistem'); // Arahkan ke halaman utama
            return;
        }

        $this->load->view('back-end/layout/login'); // Load view login
    }

    public function login() // Proses login
    {
        $username = $this->input->post('username', TRUE); // Ambil username (XSS filter aktif)
        $password = $this->input->post('password'); // Ambil password

        // Cari user berdasarkan username
        $user = $this->db
            ->get_where('users', ['username' => $username])
            ->row();

        // Jika user tidak ditemukan atau password salah
        if (!$user || !password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Username atau Password salah'); // Pesan error
            redirect('login-sistem'); // Kembali ke login
            return;
        }

        // ================= LOGIN SEBAGAI SISWA =================
        if (strtolower($user->role) === 'siswa') {

            // Ambil data anggota berdasarkan user_id
            $anggota = $this->db
                ->get_where('anggota', ['user_id' => $user->id])
                ->row();

            if (!$anggota) { // Jika data anggota tidak ada
                show_error('Data anggota tidak ditemukan.');
            }

            // Set session untuk siswa
            $this->session->set_userdata([
                'logged'      => TRUE,
                'role'        => 'siswa',
                'id_user'     => $user->id,
                'anggota_id'  => $anggota->id,
                'nama'        => $user->nama,
                'nis'         => $anggota->nis,
                'kelas'       => $anggota->kelas
            ]);
        }

        // ================= LOGIN SEBAGAI ADMIN =================
        else {

            // Set session untuk admin
            $this->session->set_userdata([
                'logged'  => TRUE,
                'role'    => 'admin',
                'id_user' => $user->id,
                'nama'    => $user->nama
            ]);
        }

        redirect('halaman-sistem'); // Setelah login sukses
    }

    public function logout() // Proses logout
    {
        $this->session->sess_destroy(); // Hapus semua session
        redirect('login-sistem'); // Kembali ke halaman login
    }
}