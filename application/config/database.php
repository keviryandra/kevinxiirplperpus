<?php // Membuka tag PHP

defined('BASEPATH') OR exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

$active_group = 'default'; // Menentukan grup koneksi database yang aktif (default)

$query_builder = TRUE; // Mengaktifkan Query Builder (mempermudah penulisan query database)

$db['default'] = array( // Konfigurasi koneksi database untuk grup 'default'

	'dsn' => '', // Data Source Name (biasanya dikosongkan jika tidak digunakan)

	'hostname' => 'localhost', // Host server database (localhost = server sendiri)

	'username' => 'root', // Username untuk login ke database

	'password' => '', // Password database (kosong jika tidak ada)

	'database' => 'perpustakaan', // Nama database yang digunakan

	'dbdriver' => 'mysqli', // Driver database yang digunakan (mysqli untuk MySQL)

	'dbprefix' => '', // Prefix otomatis untuk nama tabel (biasanya dikosongkan)

	'pconnect' => FALSE, // Menggunakan persistent connection (FALSE = tidak)

	'db_debug' => (ENVIRONMENT !== 'production'), // Menampilkan error database jika bukan mode production

	'cache_on' => FALSE, // Mengaktifkan cache query (FALSE = tidak aktif)

	'cachedir' => '', // Folder penyimpanan cache (kosong = default)

	'char_set' => 'utf8', // Karakter set yang digunakan database

	'dbcollat' => 'utf8_general_ci', // Collation database (pengaturan perbandingan karakter)

	'swap_pre' => '', // Prefix pengganti jika diperlukan (biasanya kosong)

	'encrypt' => FALSE, // Mengaktifkan koneksi terenkripsi (SSL)

	'compress' => FALSE, // Mengaktifkan kompresi koneksi (khusus MySQL)

	'stricton' => FALSE, // Mengaktifkan mode strict SQL

	'failover' => array(), // Koneksi cadangan jika koneksi utama gagal

	'save_queries' => TRUE // Menyimpan semua query yang dijalankan (berguna untuk debugging)

); // Akhir konfigurasi array database