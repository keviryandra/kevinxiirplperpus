<?php
// View: Form dan tabel data anggota - Dark Navy Modern
?>

<style>

/* ===== BACKGROUND HALAMAN ===== */
body{
    background:#eef1f6; /* warna background halaman */
}

/* ===== STYLE CARD ===== */
.modern-card{
    border:none; /* menghilangkan border card */
    border-radius:20px; /* membuat sudut card melengkung */
    background:linear-gradient(145deg,#0f172a,#1e293b); /* background gradasi gelap */
    box-shadow:0 20px 40px rgba(0,0,0,.25); /* bayangan card */
    color:#fff; /* warna teks putih */
    overflow:hidden; /* mencegah konten keluar */
}

/* ===== HEADER CARD ===== */
.card-header{
    background:transparent !important; /* background transparan */
    border-bottom:1px solid rgba(255,255,255,.08); /* garis bawah */
    font-weight:600; /* teks lebih tebal */
    padding:18px 20px; /* jarak dalam header */
    color:#fff !important; /* warna teks */
}

/* ===== LABEL FORM ===== */
label{
    font-size:13px; /* ukuran teks label */
    color:#cbd5e1; /* warna label */
    font-weight:500; /* ketebalan teks */
}

/* ===== INPUT FORM ===== */
.form-control{
    background:#0f172a; /* warna background input */
    border:1px solid rgba(255,255,255,.08); /* border input */
    color:#fff; /* warna teks input */
    border-radius:10px; /* sudut melengkung */
    font-size:14px; /* ukuran teks */
}

/* ===== INPUT SAAT DIFOKUS ===== */
.form-control:focus{
    background:#0f172a; /* background saat aktif */
    color:#fff; /* warna teks */
    border-color:#3b82f6; /* border biru */
    box-shadow:0 0 0 2px rgba(59,130,246,.3); /* efek glow */
}

/* ===== TEXTAREA ===== */
textarea.form-control{
    resize:none; /* textarea tidak bisa diperbesar */
}

/* ===== STYLE BUTTON ===== */
.btn{
    border-radius:8px; /* sudut tombol */
    font-size:13px; /* ukuran font */
    padding:6px 14px; /* padding tombol */
}

/* tombol simpan */
.btn-primary{
    background:#2563eb;
    border:none;
}

/* hover tombol simpan */
.btn-primary:hover{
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

/* tombol aktif */
.btn-success{
    background:#16a34a;
    border:none;
}

/* ===== STYLE TABLE ===== */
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
}

/* hover baris tabel */
.table tbody tr:hover{
    background:rgba(255,255,255,.03);
    transition:.2s;
}

</style>

<section class="content"> <!-- section utama halaman -->
<div class="container-fluid"> <!-- container bootstrap -->
<div class="row"> <!-- grid bootstrap -->

<!-- ================= FORM ANGGOTA ================= -->
<div class="col-md-4"> <!-- kolom form -->
<div class="card modern-card"> <!-- card form -->

<div class="card-header">
<h5 class="mb-0">
<i class="fas fa-user-plus"></i> Form Anggota <!-- judul form -->
</h5>
</div>

<form id="form-anggota"> <!-- form input anggota -->

<div class="card-body">

<input type="hidden" id="id_siswa"> <!-- menyimpan id siswa -->
<input type="hidden" id="user_id"> <!-- menyimpan id user -->

<div class="form-group">
<label>NIS</label>
<input type="text" class="form-control" id="nis"> <!-- input nis -->
</div>

<div class="form-group">
<label>Nama Siswa</label>
<input type="text" class="form-control" id="nm_siswa"> <!-- input nama -->
</div>

<div class="form-group">
<label>Kelas</label>
<input type="text" class="form-control" id="kelas"> <!-- input kelas -->
</div>

<div class="form-group">
<label>Alamat</label>
<textarea class="form-control" id="alamat"></textarea> <!-- input alamat -->
</div>

<hr>

<small>Akun Login Anggota</small>

<div class="form-group">
<label>Username</label>
<input type="text" class="form-control" id="username"> <!-- input username -->
</div>

<div class="form-group">
<label>Password</label>
<input type="password" class="form-control" id="password"> <!-- input password -->
</div>

</div>

<div class="card-footer text-right">

<button type="button" class="btn btn-primary" id="btn-simpan">
Simpan <!-- tombol simpan -->
</button>

<button type="button" class="btn btn-warning d-none" id="btn-update">
Update <!-- tombol update -->
</button>

<button type="button" class="btn btn-secondary d-none" id="btn-refresh">
Batal <!-- tombol batal -->
</button>

</div>

</form>
</div>
</div>

<!-- ================= TABLE DATA ================= -->
<div class="col-md-8">
<div class="card modern-card">

<div class="card-header">
<h5><i class="fas fa-users"></i> Data Anggota</h5> <!-- judul tabel -->
</div>

<div class="card-body table-responsive">

<table id="DataTables" class="table table-bordered table-sm"> <!-- tabel anggota -->

<thead>
<tr>
<th>No</th>
<th>Detail Anggota</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($result as $rs): ?> <!-- looping data anggota -->

<tr>

<td><?= $no++ ?></td> <!-- nomor -->

<td>
<b>NIS :</b> <?= $rs->nis ?><br>
<b>Nama :</b> <?= $rs->nama ?><br>
<b>Kelas :</b> <?= $rs->kelas ?><br>
<b>Alamat :</b> <?= $rs->alamat ?>
</td>

<td>

<div id="status_anggota<?= $rs->id ?>"> <!-- container status -->

<?php if($rs->status=='aktif'): ?>

<button class="btn btn-success btn-sm" onclick="status('<?= $rs->id ?>')">
Aktif <!-- tombol status aktif -->
</button>

<?php else: ?>

<button class="btn btn-danger btn-sm" onclick="status('<?= $rs->id ?>')">
Non Aktif <!-- tombol status non aktif -->
</button>

<?php endif ?>

</div>

</td>

<td>

<button class="btn btn-warning btn-sm" onclick="edit('<?= $rs->id ?>')">
Edit <!-- tombol edit -->
</button>

<button class="btn btn-danger btn-sm" onclick="hapus('<?= $rs->user_id ?>')">
Hapus <!-- tombol hapus -->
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

// =============================
// TOMBOL SIMPAN DATA ANGGOTA
// =============================
$('#btn-simpan').click(function(){

// mengambil data dari form
let nis       = $('#nis').val();        // mengambil NIS
let nm_siswa  = $('#nm_siswa').val();   // mengambil nama siswa
let kelas     = $('#kelas').val();      // mengambil kelas
let alamat    = $('#alamat').val();     // mengambil alamat
let username  = $('#username').val();   // mengambil username login
let password  = $('#password').val();   // mengambil password login

// validasi jika data kosong
if(nis=='' || nm_siswa=='' || kelas==''){
alert('Data wajib diisi!');
return;
}

// proses ajax kirim data ke controller
$.ajax({
url:'<?= site_url("back-end/anggota/save") ?>', // url simpan data
type:'POST', // metode post
data:{
nis:nis,
nm_siswa:nm_siswa,
kelas:kelas,
alamat:alamat,
username:username,
password:password
},
success:function(res){

alert('Data berhasil disimpan'); // notifikasi berhasil
location.reload(); // reload halaman supaya tabel update

}
});

});


// =============================
// FUNCTION EDIT DATA ANGGOTA
// =============================
function edit(id){

// ajax mengambil data anggota berdasarkan id
$.ajax({
url:'<?= site_url("back-end/anggota/edit") ?>/'+id, // url ambil data
type:'GET',
dataType:'json',
success:function(data){

// memasukkan data ke dalam form
$('#id_siswa').val(data.id); // id siswa
$('#user_id').val(data.user_id); // id user

$('#nis').val(data.nis);
$('#nm_siswa').val(data.nama);
$('#kelas').val(data.kelas);
$('#alamat').val(data.alamat);

$('#username').val(data.username);

// password tidak ditampilkan demi keamanan
$('#password').val('');

// mengubah tombol
$('#btn-simpan').addClass('d-none'); // sembunyikan tombol simpan
$('#btn-update').removeClass('d-none'); // tampilkan tombol update
$('#btn-refresh').removeClass('d-none'); // tampilkan tombol batal

}
});

}


// =============================
// TOMBOL UPDATE DATA
// =============================
$('#btn-update').click(function(){

// mengambil id
let id_siswa = $('#id_siswa').val();
let user_id  = $('#user_id').val();

// mengambil data form
let nis       = $('#nis').val();
let nm_siswa  = $('#nm_siswa').val();
let kelas     = $('#kelas').val();
let alamat    = $('#alamat').val();
let username  = $('#username').val();
let password  = $('#password').val();

// kirim data update
$.ajax({
url:'<?= site_url("back-end/anggota/update") ?>', // url update
type:'POST',
data:{
id_siswa:id_siswa,
user_id:user_id,
nis:nis,
nm_siswa:nm_siswa,
kelas:kelas,
alamat:alamat,
username:username,
password:password
},
success:function(){

alert('Data berhasil diupdate'); // notifikasi
location.reload(); // reload halaman

}
});

});


// =============================
// TOMBOL BATAL / REFRESH FORM
// =============================
$('#btn-refresh').click(function(){

// reset semua input form
$('#form-anggota')[0].reset();

// kosongkan id
$('#id_siswa').val('');
$('#user_id').val('');

// tampilkan kembali tombol simpan
$('#btn-simpan').removeClass('d-none');

// sembunyikan tombol update
$('#btn-update').addClass('d-none');

// sembunyikan tombol batal
$('#btn-refresh').addClass('d-none');

});


// =============================
// FUNCTION HAPUS DATA
// =============================
function hapus(id){

// konfirmasi sebelum hapus
if(confirm('Yakin hapus data?')){

$.ajax({
url:'<?= site_url("back-end/anggota/hapus") ?>/'+id, // url hapus
type:'POST',
success:function(){

alert('Data berhasil dihapus');
location.reload(); // reload tabel

}
});

}

}


// =============================
// FUNCTION UBAH STATUS ANGGOTA
// =============================
function status(id){

$.ajax({
url:'<?= site_url("back-end/anggota/status") ?>/'+id, // url ubah status
type:'POST',
success:function(res){

// mengganti tombol status tanpa reload
$('#status_anggota'+id).html(res);

}
});

}

</script>