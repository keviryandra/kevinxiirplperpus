<?php // Membuka tag PHP

defined('BASEPATH') or exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

class Anggota extends CI_Controller // Membuat controller Anggota yang mewarisi CI_Controller
{
    public function __construct() // Constructor dijalankan pertama kali saat controller dipanggil
    {
        parent::__construct(); // Memanggil constructor bawaan CI_Controller

        if ($this->session->userdata('logged') != 1) { // Mengecek apakah user sudah login
            redirect(site_url('login-sistem')); // Jika belum login, arahkan ke halaman login
        }

        $this->load->model('anggota_model', 'mdl'); // Load model anggota_model dengan alias mdl
    }

    public function index() // Method untuk menampilkan halaman utama data anggota
    {
        $data['page']   = 'back-end/form/anggota'; // Menentukan file view yang akan ditampilkan
        $data['judul']  = 'Data Anggota'; // Judul halaman
        $data['result'] = $this->mdl->find(); // Mengambil seluruh data anggota dari model

        $this->load->view('back-end/layout/header', $data); // Load header dan kirim data
        $this->load->view('back-end/layout/navbar'); // Load navbar
        $this->load->view('back-end/layout/sidebar'); // Load sidebar
        $this->load->view('back-end/layout/content', $data); // Load content utama
        $this->load->view('back-end/layout/footer'); // Load footer
    }

    public function save() // Method untuk menyimpan data anggota baru
    {
        $dataUser = [ // Array data untuk tabel user
            'nama'     => $this->input->post('nm_siswa'), // Ambil nama dari form
            'username' => $this->input->post('username'), // Ambil username dari form
            'password' => password_hash( // Enkripsi password
                $this->input->post('password'), // Ambil password dari form
                PASSWORD_DEFAULT // Gunakan algoritma default PHP
            ),
            'role'     => 'siswa', // Set role sebagai siswa
        ];

        $id_user = $this->mdl->simpan_data($dataUser); // Simpan data user dan ambil ID yang baru dibuat

        if ($id_user) { // Jika berhasil disimpan
            $dataAnggota = [ // Array data untuk tabel anggota
                'user_id' => $id_user, // Relasi ke tabel user
                'nis'     => $this->input->post('nis'), // Ambil NIS dari form
                'kelas'   => $this->input->post('kelas'), // Ambil kelas dari form
                'alamat'  => $this->input->post('alamat'), // Ambil alamat dari form
            ];

            $this->mdl->simpan_data_anggota($dataAnggota); // Simpan data anggota

            echo json_encode(['status' => TRUE]); // Kirim respon sukses dalam format JSON
        } else {
            echo json_encode(['status' => FALSE]); // Kirim respon gagal
        }
    }

    public function update() // Method untuk update data anggota
    {
        $dataUser = [ // Array data user yang akan diupdate
            'nama'     => $this->input->post('nm_siswa'), // Update nama
            'username' => $this->input->post('username'), // Update username
            'role'     => 'siswa', // Role tetap siswa
        ];

        if ($this->input->post('password') != '') { // Jika password diisi
            $dataUser['password'] = password_hash( // Enkripsi password baru
                $this->input->post('password'), 
                PASSWORD_DEFAULT
            );
        }

        $updateUser = $this->mdl->update_user( // Update data user berdasarkan user_id
            $this->input->post('user_id'),
            $dataUser
        );

        if ($updateUser) { // Jika update user berhasil
            $dataAnggota = [ // Data anggota yang akan diupdate
                'nis'    => $this->input->post('nis'), // Update NIS
                'kelas'  => $this->input->post('kelas'), // Update kelas
                'alamat' => $this->input->post('alamat'), // Update alamat
            ];

            $this->mdl->update_anggota( // Update tabel anggota berdasarkan id_siswa
                $this->input->post('id_siswa'),
                $dataAnggota
            );

            echo json_encode(['status' => TRUE]); // Kirim respon sukses
        } else {
            echo json_encode(['status' => FALSE]); // Kirim respon gagal
        }
    }

    public function edit($id) // Method untuk mengambil data anggota berdasarkan ID
    {
        $data = $this->mdl->findById($id); // Ambil data dari model
        echo json_encode($data); // Kirim data dalam bentuk JSON
    }

    public function hapus($user_id) // Method untuk menghapus anggota berdasarkan user_id
    {
        $this->mdl->delete($user_id); // Hapus data melalui model
        echo json_encode(['status' => TRUE]); // Kirim respon sukses
    }

    public function status($id) // Method untuk mengubah status aktif/nonaktif anggota
    {
        $row = $this->mdl->findById($id); // Ambil data anggota berdasarkan ID

        $status = ($row->status == 'aktif') ? 'nonaktif' : 'aktif'; // Toggle status

        $this->mdl->update_anggota($id, ['status' => $status]); // Update status di database

        $row = $this->mdl->findById($id); // Ambil ulang data terbaru

        if ($row->status == 'nonaktif') { // Jika status nonaktif
            $btn = '<button class="btn btn-sm btn-danger"
                        onclick="status(\'' . $row->id . '\')">
                        <i class="fa fa-eye-slash"></i> Non Aktif
                    </button>'; // Tombol merah nonaktif
        } else {
            $btn = '<button class="btn btn-sm btn-success"
                        onclick="status(\'' . $row->id . '\')">
                        <i class="fa fa-eye"></i> Aktif
                    </button>'; // Tombol hijau aktif
        }

        echo $btn; // Tampilkan tombol hasil perubahan status
    }
}