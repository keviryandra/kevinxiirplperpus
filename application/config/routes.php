<?php // Membuka tag PHP

defined('BASEPATH') OR exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

$route['default_controller'] = 'auth_login'; // Controller pertama yang dijalankan saat website dibuka

$route['404_override'] = ''; // Controller khusus jika halaman tidak ditemukan (404), kosong = default CI

$route['translate_uri_dashes'] = FALSE; // Jika TRUE, tanda strip (-) di URL otomatis diubah jadi underscore (_)

$route['data-peminjaman'] = 'back-end/peminjaman'; // URL data-peminjaman diarahkan ke controller back-end/peminjaman

$route['data-pengembalian'] = 'back-end/pengembalian'; // URL data-pengembalian diarahkan ke controller back-end/pengembalian

$route['data-riwayat'] = 'back-end/riwayat'; // URL data-riwayat diarahkan ke controller back-end/riwayat

$route['halaman-sistem'] = 'main'; // URL halaman-sistem diarahkan ke controller main

$route['login-sistem'] = 'auth_login'; // URL login-sistem diarahkan ke controller auth_login

$route['logout-sistem'] = 'auth_login/logout'; // URL logout-sistem diarahkan ke method logout pada controller auth_login

$route['registrasi-anggota'] = 'registrasi'; // URL registrasi-anggota diarahkan ke controller registrasi

$route['registrasi-save'] = 'registrasi/save'; // URL registrasi-save diarahkan ke method save pada controller registrasi


$route['data-anggota'] = 'back-end/anggota'; // URL data-anggota diarahkan ke controller back-end/anggota

$route['back-end/anggota/save'] = 'back-end/anggota/save'; // Route untuk menyimpan data anggota

$route['back-end/anggota/update'] = 'back-end/anggota/update'; // Route untuk update data anggota

$route['back-end/anggota/edit/(:num)'] = 'back-end/anggota/edit/$1'; // Route edit anggota berdasarkan ID (angka)

$route['back-end/anggota/hapus/(:num)'] = 'back-end/anggota/hapus/$1'; // Route hapus anggota berdasarkan ID (angka)

$route['back-end/anggota/status/(:num)'] = 'back-end/anggota/status/$1'; // Route ubah status anggota berdasarkan ID


$route['data-buku'] = 'back-end/buku'; // URL data-buku diarahkan ke controller back-end/buku

$route['back-end/buku/save'] = 'back-end/buku/save'; // Route untuk menyimpan data buku

$route['back-end/buku/update'] = 'back-end/buku/update'; // Route untuk update data buku

$route['back-end/buku/edit/(:num)'] = 'back-end/buku/edit/$1'; // Route edit buku berdasarkan ID (angka)

$route['back-end/buku/hapus/(:num)'] = 'back-end/buku/hapus/$1'; // Route hapus buku berdasarkan ID (angka)


$route['back-end/riwayat/viewBuku/(:num)'] = 'back-end/riwayat/viewBuku/$1'; // Route untuk melihat detail buku dari peminjaman

$route['back-end/riwayat/clearDenda/(:num)'] = 'back-end/riwayat/clearDenda/$1'; // Route untuk hapus denda peminjaman