<?php
// View: Form dan tabel data buku - Dark Navy Modern
?>

<style>

/* ===== BACKGROUND HALAMAN ===== */
body{
    background:#eef1f6; /* warna background utama halaman */
}

/* ===== CARD STYLE ===== */
.modern-card{
    border:none; /* menghilangkan border card */
    border-radius:20px; /* membuat sudut card melengkung */
    background:linear-gradient(145deg,#0f172a,#1e293b); /* warna gradasi gelap */
    box-shadow:0 20px 40px rgba(0,0,0,.25); /* bayangan card */
    color:#fff; /* warna teks */
    overflow:hidden; /* mencegah konten keluar dari card */
}

/* ===== HEADER CARD ===== */
.card-header{
    background:transparent !important; /* header transparan */
    border-bottom:1px solid rgba(255,255,255,.08); /* garis bawah header */
    font-weight:600; /* teks lebih tebal */
    padding:18px 20px; /* jarak dalam header */
    color:#fff !important; /* warna teks */
}

/* ===== INPUT FORM ===== */
.form-control{
    background:#0f172a; /* background input */
    border:1px solid rgba(255,255,255,.08); /* border input */
    color:#fff; /* warna teks input */
    border-radius:10px; /* sudut input */
    font-size:14px; /* ukuran font */
}

/* ===== INPUT SAAT DIFOKUS ===== */
.form-control:focus{
    background:#0f172a; /* warna tetap saat aktif */
    color:#fff;
    border-color:#3b82f6; /* border biru */
    box-shadow:0 0 0 2px rgba(59,130,246,.3); /* efek glow */
}

/* ===== LABEL FORM ===== */
label{
    font-size:13px; /* ukuran teks label */
    color:#cbd5e1; /* warna label */
    font-weight:500; /* ketebalan teks */
}

/* ===== BUTTON STYLE ===== */
.btn{
    border-radius:8px; /* sudut tombol */
    font-size:13px; /* ukuran teks */
    padding:6px 14px; /* jarak dalam tombol */
}

/* tombol simpan */
.btn-success{
    background:#2563eb;
    border:none;
}

/* hover tombol simpan */
.btn-success:hover{
    background:#1d4ed8;
}

/* tombol edit */
.btn-warning{
    background:#f59e0b;
    border:none;
    color:#fff;
}

/* tombol hapus */
.btn-danger{
    background:#ef4444;
    border:none;
}

/* tombol batal */
.btn-secondary{
    background:#475569;
    border:none;
}

/* ===== TABLE STYLE ===== */
.table{
    color:#fff; /* warna teks tabel */
}

/* header tabel */
.table thead{
    background:rgba(255,255,255,.05);
}

/* header kolom */
.table th{
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#94a3b8;
    border-color:rgba(255,255,255,.05) !important;
}

/* isi tabel */
.table td{
    border-color:rgba(255,255,255,.05) !important;
}

/* efek hover tabel */
.table tbody tr:hover{
    background:rgba(255,255,255,.03);
    transition:.2s;
}

/* ===== DATATABLE DARK MODE ===== */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate{
    color:#cbd5e1;
}

/* input datatable */
.dataTables_wrapper input,
.dataTables_wrapper select{
    background:#0f172a;
    border:1px solid rgba(255,255,255,.1);
    color:#fff;
}

</style>

<section class="content"> <!-- section utama halaman -->
<div class="container-fluid"> <!-- container bootstrap -->
<div class="row"> <!-- grid bootstrap -->

<!-- ================= FORM BUKU ================= -->
<div class="col-md-4"> <!-- kolom form -->
<div class="card modern-card"> <!-- card form -->

<div class="card-header">
<h5 class="mb-0">
<i class="fas fa-book"></i> Form Buku <!-- judul form -->
</h5>
</div>

<form id="form-buku"> <!-- form input buku -->
<div class="card-body">

<input type="hidden" name="id" id="id"> <!-- menyimpan id buku -->

<div class="form-group">
<label>Kode Buku</label>
<input type="text" name="kode_buku" id="kode_buku" class="form-control" required> <!-- input kode buku -->
</div>

<div class="form-group">
<label>Judul</label>
<input type="text" name="judul" id="judul" class="form-control" required> <!-- input judul buku -->
</div>

<div class="form-group">
<label>Pengarang</label>
<input type="text" name="pengarang" id="pengarang" class="form-control"> <!-- input pengarang -->
</div>

<div class="form-group">
<label>Penerbit</label>
<input type="text" name="penerbit" id="penerbit" class="form-control"> <!-- input penerbit -->
</div>

<div class="form-group">
<label>Tahun</label>
<input type="number" name="tahun" id="tahun" class="form-control"> <!-- input tahun terbit -->
</div>

<div class="form-group">
<label>Stok</label>
<input type="number" name="stok" id="stok" class="form-control"> <!-- input jumlah stok buku -->
</div>

</div>

<div class="card-footer bg-transparent text-right border-0">

<button type="button" class="btn btn-success" id="btn-simpan">
<i class="fas fa-save"></i> Simpan <!-- tombol simpan data -->
</button>

<button type="button" class="btn btn-warning d-none" id="btn-update">
<i class="fas fa-edit"></i> Update <!-- tombol update data -->
</button>

<button type="button" class="btn btn-secondary d-none" id="btn-refresh">
Batal <!-- tombol batal -->
</button>

</div>
</form>

</div>
</div>

<!-- ================= TABLE DATA BUKU ================= -->
<div class="col-md-8">
<div class="card modern-card">

<div class="card-header">
<h5 class="mb-0">
<i class="fas fa-book-open"></i> Data Buku <!-- judul tabel -->
</h5>
</div>

<div class="card-body table-responsive">

<table id="table-buku" class="table table-bordered table-sm"> <!-- tabel buku -->

<thead class="text-center">
<tr>
<th>No</th>
<th>Detail Buku</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no = 1; foreach ($result as $r): ?> <!-- looping data buku -->

<tr>

<td class="text-center"><?= $no++ ?></td> <!-- nomor -->

<td>
<div><b>Kode</b> : <?= $r->kode_buku ?></div> <!-- kode buku -->
<div><b>Judul</b> : <?= $r->judul ?></div> <!-- judul buku -->
<div><b>Pengarang</b> : <?= $r->pengarang ?></div> <!-- pengarang -->
<div><b>Penerbit</b> : <?= $r->penerbit ?></div> <!-- penerbit -->
</td>

<td class="text-center"><?= $r->tahun ?></td> <!-- tahun -->
<td class="text-center"><?= $r->stok ?></td> <!-- stok -->

<td class="text-center">

<button class="btn btn-warning btn-sm" onclick="edit(<?= $r->id ?>)">
<i class="fas fa-edit"></i> <!-- tombol edit -->
</button>

<button class="btn btn-danger btn-sm" onclick="hapus(<?= $r->id ?>)">
<i class="fas fa-trash"></i> <!-- tombol hapus -->
</button>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

</div>
</div>
</div>

</div>
</div>
</section>

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>

<script>

// tombol simpan data buku
$('#btn-simpan').click(function(){

let kode_buku = $('#kode_buku').val().trim(); // mengambil kode buku
let judul = $('#judul').val().trim(); // mengambil judul
let pengarang = $('#pengarang').val().trim(); // mengambil pengarang
let penerbit = $('#penerbit').val().trim(); // mengambil penerbit
let tahun = $('#tahun').val().trim(); // mengambil tahun
let stok = $('#stok').val().trim(); // mengambil stok

// validasi input kosong
if(!kode_buku || !judul || !tahun || !stok){
alert('Kode buku, judul, tahun, dan stok wajib diisi');
return;
}

// ajax simpan data
$.ajax({
url:'<?= site_url("back-end/buku/save") ?>', // url simpan data
type:'POST', // metode kirim
data:{kode_buku,judul,pengarang,penerbit,tahun,stok}, // data dikirim
dataType:'json',

success:function(res){

if(res.status){
alert('Data buku berhasil disimpan'); // notifikasi berhasil
location.reload(); // reload halaman
}else{
alert('Gagal menyimpan data');
}

}

});

});


// fungsi edit buku
function edit(id){

$.ajax({

url:'<?= site_url("back-end/buku/edit") ?>/'+id, // mengambil data buku
type:'GET',
dataType:'json',

success:function(data){

$('#id').val(data.id); // isi id buku
$('#kode_buku').val(data.kode_buku); // isi kode buku
$('#judul').val(data.judul); // isi judul
$('#pengarang').val(data.pengarang); // isi pengarang
$('#penerbit').val(data.penerbit); // isi penerbit
$('#tahun').val(data.tahun); // isi tahun
$('#stok').val(data.stok); // isi stok

// toggle tombol
$('#btn-simpan').addClass('d-none');
$('#btn-update').removeClass('d-none');
$('#btn-refresh').removeClass('d-none');

}

});

}

// tombol update data buku
$('#btn-update').click(function(){

let id = $('#id').val(); // mengambil id buku
let kode_buku = $('#kode_buku').val().trim(); // mengambil kode buku
let judul = $('#judul').val().trim(); // mengambil judul
let pengarang = $('#pengarang').val().trim(); // mengambil pengarang
let penerbit = $('#penerbit').val().trim(); // mengambil penerbit
let tahun = $('#tahun').val().trim(); // mengambil tahun
let stok = $('#stok').val().trim(); // mengambil stok

// validasi input kosong
if(!kode_buku || !judul || !tahun || !stok){
alert('Kode buku, judul, tahun, dan stok wajib diisi');
return;
}

// ajax update data
$.ajax({

url:'<?= site_url("back-end/buku/update") ?>', // url update data
type:'POST', // metode kirim
data:{id,kode_buku,judul,pengarang,penerbit,tahun,stok}, // data dikirim
dataType:'json',

success:function(res){

if(res.status){
alert('Data buku berhasil diupdate'); // notifikasi berhasil
location.reload(); // reload halaman
}else{
alert('Gagal update data');
}

}

});

});


// fungsi hapus buku
function hapus(id){

if(confirm('Yakin ingin menghapus buku ini?')){

$.ajax({

url:'<?= site_url("back-end/buku/hapus") ?>/'+id,
type:'POST',
dataType:'json',

success:function(res){

if(res.status){
alert('Data buku berhasil dihapus');
location.reload();
}

}

});

}

}


// reset form
function refresh(){

$('#form-buku')[0].reset(); // reset form
$('#id').val(''); // kosongkan id

$('#btn-simpan').removeClass('d-none'); // tampilkan tombol simpan
$('#btn-update').addClass('d-none'); // sembunyikan tombol update
$('#btn-refresh').addClass('d-none'); // sembunyikan tombol batal

}


// inisialisasi datatable
$(document).ready(function(){

$('#table-buku').DataTable({

language:{
url:"//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" // bahasa indonesia
}

});

});

</script>