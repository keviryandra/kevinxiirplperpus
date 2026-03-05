<?php // Membuka tag PHP

defined('BASEPATH') OR exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui CodeIgniter

$autoload['packages'] = array(); // Tidak ada package tambahan yang di-load otomatis

$autoload['libraries'] = array('database', 'session', 'form_validation'); // Load otomatis library database (koneksi DB), session (menyimpan data login), dan form_validation (validasi form)

$autoload['drivers'] = array(); // Tidak ada driver tambahan yang di-load otomatis

$autoload['helper'] = array('form', 'url'); // Load otomatis helper form (membantu pembuatan form) dan url (membantu pengelolaan URL)

$autoload['config'] = array(); // Tidak ada file config custom yang di-load otomatis

$autoload['language'] = array(); // Tidak ada file bahasa yang di-load otomatis

$autoload['model'] = array(); // Tidak ada model yang di-load otomatis