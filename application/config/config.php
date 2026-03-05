<?php // Membuka tag PHP

defined('BASEPATH') OR exit('No direct script access allowed'); // Mencegah file diakses langsung tanpa melalui sistem CodeIgniter

$config['base_url'] = 'http://localhost/perpusni/'; // URL dasar website (wajib diisi, digunakan untuk membuat link otomatis)

$config['index_page'] = ''; // Menghilangkan index.php dari URL (biasanya karena pakai .htaccess / mod_rewrite)

$config['uri_protocol'] = 'REQUEST_URI'; // Menentukan metode pengambilan URI dari server

$config['url_suffix'] = ''; // Tambahan akhiran URL (misal .html), kosong berarti tidak ada

$config['language'] = 'english'; // Bahasa default sistem CodeIgniter

$config['charset'] = 'UTF-8'; // Set karakter encoding default (mendukung hampir semua karakter)

$config['enable_hooks'] = FALSE; // Mengaktifkan atau menonaktifkan fitur hooks (FALSE = tidak aktif)

$config['subclass_prefix'] = 'MY_'; // Prefix untuk extend core class CodeIgniter (misal MY_Controller)

$config['composer_autoload'] = FALSE; // Menentukan apakah autoload Composer diaktifkan

$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-'; // Karakter yang diizinkan dalam URL (untuk keamanan)

$config['enable_query_strings'] = FALSE; // Mengaktifkan penggunaan query string (?c=controller&m=function)

$config['controller_trigger'] = 'c'; // Parameter untuk memanggil controller jika query string aktif

$config['function_trigger'] = 'm'; // Parameter untuk memanggil method/function jika query string aktif

$config['directory_trigger'] = 'd'; // Parameter untuk memanggil folder controller jika query string aktif

$config['allow_get_array'] = TRUE; // Mengizinkan penggunaan $_GET

$config['log_threshold'] = 0; // Level logging (0 = tidak mencatat log error)

$config['log_path'] = ''; // Lokasi penyimpanan file log (kosong = default application/logs/)

$config['log_file_extension'] = ''; // Ekstensi file log (kosong = default .php)

$config['log_file_permissions'] = 0644; // Permission file log yang dibuat

$config['log_date_format'] = 'Y-m-d H:i:s'; // Format tanggal pada file log

$config['error_views_path'] = ''; // Lokasi custom halaman error (kosong = default)

$config['cache_path'] = ''; // Lokasi folder cache (kosong = default application/cache/)

$config['cache_query_string'] = FALSE; // Apakah cache mempertimbangkan query string

$config['encryption_key'] = 'perpus-ukom-rpl-2026'; // Kunci enkripsi untuk fitur encryption & session

$config['sess_driver'] = 'files'; // Driver session yang digunakan (files = disimpan dalam file)

$config['sess_cookie_name'] = 'ci_session'; // Nama cookie session

$config['sess_samesite'] = 'Lax'; // Pengaturan keamanan SameSite cookie

$config['sess_expiration'] = 7200; // Masa berlaku session dalam detik (7200 detik = 2 jam)

$config['sess_save_path'] = NULL; // Lokasi penyimpanan session (NULL = default sistem)

$config['sess_match_ip'] = FALSE; // Apakah session harus cocok dengan IP user

$config['sess_time_to_update'] = 300; // Waktu regenerasi session ID (dalam detik)

$config['sess_regenerate_destroy'] = FALSE; // Hapus session lama saat regenerasi ID (FALSE = tidak langsung dihapus)

$config['cookie_prefix'] = ''; // Prefix untuk nama cookie

$config['cookie_domain'] = ''; // Domain cookie (kosong = domain saat ini)

$config['cookie_path'] = '/'; // Path cookie (default root)

$config['cookie_secure'] = FALSE; // TRUE jika hanya boleh lewat HTTPS

$config['cookie_httponly'] = FALSE; // TRUE jika cookie tidak bisa diakses via JavaScript

$config['cookie_samesite'] = 'Lax'; // Pengaturan SameSite untuk cookie

$config['standardize_newlines'] = FALSE; // Standarisasi newline input (fitur lama / deprecated)

$config['global_xss_filtering'] = FALSE; // Aktifkan filter XSS global (deprecated, tidak disarankan)

$config['csrf_protection'] = FALSE; // Mengaktifkan proteksi CSRF (disarankan TRUE untuk keamanan)

$config['csrf_token_name'] = 'csrf_test_name'; // Nama token CSRF

$config['csrf_cookie_name'] = 'csrf_cookie_name'; // Nama cookie CSRF

$config['csrf_expire'] = 7200; // Masa berlaku token CSRF dalam detik

$config['csrf_regenerate'] = TRUE; // Regenerasi token setiap submit form

$config['csrf_exclude_uris'] = array(); // Daftar URI yang tidak menggunakan CSRF

$config['compress_output'] = FALSE; // Mengaktifkan kompresi Gzip output

$config['time_reference'] = 'local'; // Referensi waktu sistem (local = waktu server)

$config['rewrite_short_tags'] = FALSE; // Mengaktifkan rewrite short tag PHP 

$config['proxy_ips'] = ''; //Daftar IP proxy jika server menggunakan reverse proxy