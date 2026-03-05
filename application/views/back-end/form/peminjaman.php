<?php
// VIEW: Form Peminjaman - Modern UI Full Version
?>

<?php
// VIEW: Form Peminjaman - Dark Modern Version
?>

<style>

/* ===== BACKGROUND ===== */
body{
    background: #eef1f6; /* warna background utama halaman */
}

/* ===== CARD ===== */
.card-modern{
    border:none; /* menghilangkan border card */
    border-radius:20px; /* membuat sudut card melengkung */
    background: linear-gradient(145deg,#0f172a,#1e293b); /* background gradasi gelap */
    box-shadow:0 20px 40px rgba(0,0,0,.25); /* bayangan card */
    color:#fff; /* warna teks */
}

/* ===== HEADER ===== */
.card-header-modern{
    padding:22px 25px; /* jarak dalam header */
    border-bottom:1px solid rgba(255,255,255,.08); /* garis bawah header */
}

.card-header-modern h3{
    margin:0; /* menghapus margin default */
    font-weight:600; /* membuat teks agak tebal */
    font-size:18px; /* ukuran font */
}

/* ===== FORM ===== */
.form-label{
    font-weight:500; /* ketebalan teks label */
    font-size:13px; /* ukuran font label */
    margin-bottom:6px; /* jarak bawah label */
    color:#cbd5e1; /* warna teks label */
}

.form-control-modern{
    border-radius:10px; /* sudut input */
    border:1px solid rgba(255,255,255,.08); /* border tipis */
    padding:8px 14px; /* jarak dalam input */
    font-size:14px; /* ukuran teks */
    background:#0f172a; /* background input */
    color:#fff; /* warna teks */
    transition:.3s; /* animasi saat hover/focus */
    width:100%; /* lebar penuh */
}

.form-control-modern:focus{
    border-color:#3b82f6; /* warna border saat focus */
    box-shadow:0 0 0 2px rgba(59,130,246,.3); /* efek glow */
    outline:none; /* menghilangkan outline default */
}

/* ===== DROPDOWN CUSTOM DARK ===== */
select.form-control-modern{
    appearance:none; /* menghilangkan style default browser */
    background-image:url("data:image/svg+xml;charset=UTF-8,%3Csvg fill='%233b82f6' height='20' viewBox='0 0 24 24' width='20' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E"); /* icon dropdown */
    background-repeat:no-repeat; /* agar icon tidak berulang */
    background-position:right 12px center; /* posisi icon dropdown */
    background-size:16px; /* ukuran icon */
    padding-right:35px; /* ruang untuk icon */
}

/* ===== BADGE ===== */
.badge-info-modern{
    background:rgba(59,130,246,.15); /* background badge */
    color:#60a5fa; /* warna teks badge */
    padding:6px 14px; /* jarak dalam badge */
    border-radius:20px; /* membuat badge bulat */
    font-size:12px; /* ukuran teks */
}

/* ===== BUTTON ===== */
.btn-modern{
    border-radius:8px; /* sudut tombol */
    padding:7px 18px; /* padding tombol */
    font-size:13px; /* ukuran teks */
    font-weight:500; /* ketebalan teks */
}

.btn-primary-modern{
    background:#2563eb; /* warna tombol utama */
    border:none; /* tanpa border */
    color:#fff; /* teks putih */
}

.btn-primary-modern:hover{
    background:#1d4ed8; /* warna saat hover */
}

.btn-outline-modern{
    border:1px solid #3b82f6; /* border biru */
    background:transparent; /* background transparan */
    color:#3b82f6; /* warna teks */
}

.btn-outline-modern:hover{
    background:#3b82f6; /* warna saat hover */
    color:#fff; /* teks berubah putih */
}

/* ===== TABLE ===== */
.table-modern{
    border-radius:10px; /* sudut tabel */
    overflow:hidden; /* mencegah isi keluar */
    color:#fff; /* warna teks tabel */
}

.table-modern thead{
    background:rgba(255,255,255,.05); /* background header tabel */
}

.table-modern th{
    font-size:12px; /* ukuran font */
    text-transform:uppercase; /* huruf kapital */
    letter-spacing:.5px; /* jarak huruf */
    color:#94a3b8; /* warna teks header */
}

.table-modern td{
    background:transparent; /* background cell */
    border-color:rgba(255,255,255,.05); /* warna garis tabel */
}

.table-modern tbody tr:hover{
    background:rgba(255,255,255,.03); /* efek hover baris */
}

/* ===== MODAL ===== */
.modal-content{
    border-radius:18px; /* sudut modal */
    background:#0f172a; /* background modal */
    color:#fff; /* warna teks */
}

.modal-header{
    background:#1e293b; /* background header modal */
    border-bottom:1px solid rgba(255,255,255,.08); /* garis bawah */
}

.modal-body table{
    color:#fff; /* warna tabel dalam modal */
}

</style>


<section class="content-header"> <!-- section header halaman -->
<div class="container-fluid"> <!-- container bootstrap -->

<div class="card card-modern"> <!-- card utama halaman -->

<div class="card-header-modern"> <!-- header card -->
<h3><i class="fa fa-book"></i> Form Peminjaman Buku</h3> <!-- judul halaman -->
</div>

<div class="card-body p-4"> <!-- isi card -->

<div class="row"> <!-- row bootstrap -->

<!-- ===== FORM KIRI ===== -->
<div class="col-lg-4"> <!-- kolom kiri -->
<form id="form-peminjaman"> <!-- form peminjaman -->

<?php if($this->session->userdata('role') == 'admin'): ?> <!-- jika user admin -->

<div class="mb-3">
<label class="form-label">Pilih Anggota</label> <!-- label anggota -->

<select name="anggota_id" class="form-control-modern" required> <!-- dropdown anggota -->

<option value="">-- Pilih Anggota --</option> <!-- pilihan default -->

<?php foreach($resultAnggota as $a): ?> <!-- looping anggota -->

<option value="<?= $a->id ?>"> <!-- value id anggota -->
<?= $a->nama ?> <!-- tampilkan nama -->
</option>

<?php endforeach; ?> <!-- akhir loop -->

</select>
</div>

<?php else: ?> <!-- jika bukan admin -->

<div class="mb-3">
<label class="form-label">Nama Anggota</label>

<input type="text"
class="form-control-modern"
value="<?= $this->session->userdata('nama') ?>"
readonly> <!-- menampilkan nama user login -->

<input type="hidden"
name="anggota_id"
value="<?= $this->session->userdata('anggota_id') ?>"> <!-- menyimpan id anggota -->

</div>

<?php endif; ?>

<div class="mb-3">
<label class="form-label">Tanggal Pinjam</label>

<input type="date"
class="form-control-modern"
name="tgl_pinjam"
value="<?= date('Y-m-d') ?>"> <!-- default tanggal hari ini -->

</div>

<div class="mb-3">
<label class="form-label">Tanggal Kembali</label>

<input type="date"
class="form-control-modern"
id="tgl_kembali"
name="tgl_kembali"> <!-- input tanggal kembali -->

</div>

</form>
</div>


<!-- ===== LIST BUKU ===== -->
<div class="col-lg-8"> <!-- kolom kanan daftar buku -->

<div class="d-flex justify-content-between align-items-center mb-3">

<span class="badge-info-modern">
Tambahkan buku ke daftar pinjaman <!-- informasi untuk user -->
</span>

<button type="button"
class="btn btn-modern btn-outline-modern"
onclick="buku();"> <!-- membuka modal list buku -->

<i class="fa fa-plus"></i> Pilih Buku
</button>

</div>

<table class="table table-bordered table-modern">

<thead>
<tr>
<th width="5%">No</th> <!-- nomor -->
<th>Detail Buku</th> <!-- detail buku -->
<th width="10%">Qty</th> <!-- jumlah buku -->
<th width="10%">Aksi</th> <!-- aksi hapus -->
</tr>
</thead>

<tbody id="viewListBuku"></tbody> <!-- tempat menampilkan daftar buku via ajax -->

</table>

</div>

<div class="col-12 text-end mt-4">

<button type="button"
class="btn btn-modern btn-primary-modern"
id="btn-simpan"> <!-- tombol simpan peminjaman -->

<i class="fa fa-save"></i> Proses Peminjaman

</button>

</div>

</div>

</div>
</div>
</div>
</section>


<!-- ================= MODAL LIST BUKU ================= -->
<div class="modal fade" id="modalListBuku"> <!-- modal daftar buku -->

<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5><i class="fa fa-book-open"></i> List Buku</h5> <!-- judul modal -->

<button type="button" class="close text-white" data-dismiss="modal">
<span>&times;</span> <!-- tombol tutup modal -->
</button>

</div>

<div class="modal-body">

<table class="table table-striped table-sm"> <!-- tabel daftar buku -->

<thead>
<tr>
<th>Kode</th>
<th>Judul</th>
<th class="text-center">Stok</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>

<?php foreach($resultBuku as $b): ?> <!-- looping data buku -->

<tr>

<td><?= $b->kode_buku ?></td> <!-- kode buku -->

<td><?= $b->judul ?></td> <!-- judul buku -->

<td class="text-center"><?= $b->stok ?></td> <!-- stok buku -->

<td class="text-center">

<button class="btn btn-sm btn-primary-modern"
onclick="pilihBuku('<?= $b->id ?>')"> <!-- memilih buku -->

Pilih

</button>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>
</div>
</div>



<!-- ================= JAVASCRIPT ================= -->
<script>

$(document).ready(function(){

viewBuku(); // menjalankan fungsi untuk menampilkan daftar buku

$("#btn-simpan").click(function(){ // event ketika tombol simpan diklik

var form = new FormData(document.getElementById("form-peminjaman")); // mengambil data form

if($("#tgl_kembali").val() == ""){ // validasi tanggal kembali
alert("Tanggal kembali wajib diisi!");
return false;
}

$.ajax({
type:"POST", // method kirim POST
url:"<?= site_url('back-end/peminjaman/save') ?>", // url simpan peminjaman
data:form, // data form dikirim
contentType:false, // agar formdata bisa dikirim
processData:false, // agar jquery tidak memproses data
dataType:"JSON", // response JSON

success:function(res){ // jika request berhasil

if(res.status){ // jika status true
alert("Peminjaman berhasil 🔥"); // notifikasi sukses
location.reload(); // reload halaman
}else{
alert("Gagal simpan!"); // notifikasi gagal
}

}

});

});

});

function buku(){
$("#modalListBuku").modal('show'); // menampilkan modal list buku
}

function pilihBuku(id){

$.post("<?= site_url('back-end/peminjaman/tambahBuku') ?>",
{id_buku:id}, // mengirim id buku
function(res){

if(res.Pesan){
alert(res.Pesan); // jika ada pesan error
}else{
viewBuku(); // refresh daftar buku
$("#modalListBuku").modal('hide'); // menutup modal
}

},"JSON");

}

function viewBuku(){
$("#viewListBuku").load("<?= site_url('back-end/peminjaman/viewListBuku') ?>"); 
// mengambil data list buku dari server lalu dimasukkan ke tbody
}

function ubahQty(id, delta){

$.ajax({
type: "POST",
url: "<?= site_url('back-end/peminjaman/ubahQty') ?>/"+id+"/"+delta, // ubah jumlah buku
dataType: "JSON",

success: function(res){

if(res.status){
viewBuku(); // reload daftar buku
}else{
alert('Gagal memperbarui jumlah');
}

}

});

}

function hapusBuku(id){

if(!confirm('Hapus buku dari daftar?')) return; // konfirmasi hapus

$.ajax({
type: "POST",
url: "<?= site_url('back-end/peminjaman/hapusBuku') ?>/"+id, // url hapus buku
dataType: "JSON",

success: function(res){

if(res.status){
viewBuku(); // refresh daftar buku
}else{
alert('Gagal menghapus buku');
}

}

});

}

</script>