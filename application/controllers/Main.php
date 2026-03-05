<?php
defined('BASEPATH') OR exit('No direct script access allowed'); // Cegah akses langsung file

// Controller Main
// Mengatur halaman utama setelah login

class Main extends CI_Controller
{
    public function __construct()
    {
        parent::__construct(); // Panggil constructor bawaan CI

        // Cek apakah user sudah login
        if (!$this->session->userdata('logged')) {
            redirect('login-sistem'); // Jika belum login, arahkan ke halaman login
            exit;
        }
    }

    public function index() // Halaman dashboard utama
    {
        $data['page']  = 'back-end/dashboard'; // View isi konten
        $data['judul'] = 'Dashboard'; // Judul halaman

        // Load template layout
        $this->load->view('back-end/layout/header', $data);
        $this->load->view('back-end/layout/navbar');
        $this->load->view('back-end/layout/sidebar');
        $this->load->view('back-end/layout/content', $data);
        $this->load->view('back-end/layout/footer');
    }
}