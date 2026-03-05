<?php
// View: Form pengembalian - halaman untuk memproses pengembalian buku
?>

<section class="content-header"> <!-- Section utama halaman -->
  <div class="container-fluid"> <!-- Container Bootstrap -->

<style>

/* ===== CARD DARK ===== */
.card {
  border: none; /* menghilangkan border default card */
  border-radius: 20px; /* membuat sudut card melengkung */
  background: #0f172a; /* warna background card */
  color: #e2e8f0; /* warna teks di card */
  box-shadow: 0 20px 50px rgba(0,0,0,.5); /* bayangan card */
  overflow: hidden; /* agar isi tidak keluar dari card */
}

.card-header {
  background: linear-gradient(135deg,#1e293b,#0f172a); /* background gradasi header */
  border-bottom: 1px solid rgba(255,255,255,.05); /* garis bawah header */
  padding: 18px 25px; /* jarak dalam header */
}

.card-title {
  margin: 0; /* hilangkan margin */
  font-weight: 600; /* ketebalan font */
  font-size: 16px; /* ukuran font */
  color: #fff; /* warna teks */
}

.card-title i {
  margin-right: 8px; /* jarak icon dengan teks */
  color: #3b82f6; /* warna icon */
}

/* ===== TABLE ===== */
.table {
  color: #cbd5e1; /* warna teks tabel */
}

.table thead th {
  background: #1e293b; /* warna background header tabel */
  border: none; /* hilangkan border */
  font-size: 13px; /* ukuran font */
  color: #94a3b8; /* warna teks header */
  text-align: center; /* teks rata tengah */
}

.table tbody tr {
  transition: .3s; /* animasi hover */
}

.table tbody tr:hover {
  background: rgba(59,130,246,.08); /* efek hover baris */
}

.table td {
  border-color: rgba(255,255,255,.05); /* warna garis tabel */
  font-size: 13px; /* ukuran teks */
  vertical-align: middle; /* posisi tengah vertikal */
}

/* ===== BADGE ===== */
.badge-success {
  background: rgba(34,197,94,.15); /* background badge sukses */
  color: #22c55e; /* warna teks */
  border-radius: 20px; /* bentuk bulat */
  padding: 6px 14px; /* padding badge */
  font-weight: 500; /* ketebalan teks */
}

.badge-danger {
  background: rgba(239,68,68,.15); /* background badge merah */
  color: #ef4444; /* warna teks */
  border-radius: 20px;
  padding: 6px 14px;
  font-weight: 500;
}

/* ===== BUTTON ===== */
.btn {
  border-radius: 14px; /* sudut tombol */
  transition: .3s; /* animasi */
}

.btn-primary {
  background: linear-gradient(135deg,#2563eb,#3b82f6); /* warna tombol biru */
  border: none; /* hilangkan border */
}

.btn-primary:hover {
  transform: translateY(-2px); /* efek naik saat hover */
  box-shadow: 0 10px 25px rgba(59,130,246,.4); /* bayangan tombol */
}

.btn-danger:hover {
  transform: translateY(-2px); /* efek hover tombol merah */
  box-shadow: 0 10px 25px rgba(239,68,68,.4);
}

/* ===== INPUT ===== */
.form-control {
  background: #1e293b; /* background input */
  border: 1px solid rgba(255,255,255,.08); /* border input */
  color: #fff; /* warna teks */
  border-radius: 12px; /* sudut input */
}

.form-control:focus {
  border-color: #3b82f6; /* warna border saat focus */
  box-shadow: 0 0 0 2px rgba(59,130,246,.2); /* efek glow */
  background: #1e293b;
  color: #fff;
}

/* ===== MODAL DARK ===== */
.modal-content {
  background: #0f172a; /* background modal */
  border-radius: 20px; /* sudut modal */
  border: 1px solid rgba(255,255,255,.05); /* border tipis */
  color: #e2e8f0; /* warna teks */
  box-shadow: 0 30px 60px rgba(0,0,0,.6); /* bayangan modal */
  animation: fadeZoom .3s ease; /* animasi muncul */
}

.modal-header {
  background: linear-gradient(135deg,#1e293b,#0f172a); /* header modal */
  border-bottom: 1px solid rgba(255,255,255,.05);
  color: #fff;
}

.modal-title i {
  color: #3b82f6; /* warna icon judul modal */
}

@keyframes fadeZoom {
  from {opacity:0; transform:scale(.9);} /* awal animasi */
  to {opacity:1; transform:scale(1);} /* akhir animasi */
}

</style>

<!-- ================= CARD UTAMA ================= -->
<div class="card card-primary"> <!-- card utama -->
<div class="card-header">
<h3 class="card-title">
<i class="fa fa-undo"></i> Data Pengembalian Buku <!-- judul halaman -->
</h3>
</div>

<div class="card-body">
<div class="table-responsive">

<table id="DataTables" class="table table-striped table-hover"> <!-- tabel data -->
<thead class="text-center">
<tr>
<th>No</th>
<th>No Peminjaman</th>
<th>Detail Anggota</th>
<th>Denda</th>
<th>Status</th>
<th>#</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach ($resultPeminjaman as $rs): ?> <!-- looping data peminjaman -->

<?php
$denda = 5000; // tarif denda per hari
$tgl_sekarang = date('Y-m-d'); // tanggal hari ini
$jatuhTempo = new DateTime($rs->tgl_kembali); // tanggal jatuh tempo
$dikembalikan = new DateTime($tgl_sekarang); // tanggal sekarang

$total = ($dikembalikan <= $jatuhTempo) 
? 0 
: $jatuhTempo->diff($dikembalikan)->days * $denda; // hitung total denda
?>

<tr>

<td class="text-center"><?= $no++ ?></td> <!-- nomor urut -->

<td class="text-center">
<b>ID-<?= $rs->id ?></b><br> <!-- id peminjaman -->
<?= date('d-m-Y', strtotime($rs->tgl_pinjam)) ?> →
<?= date('d-m-Y', strtotime($rs->tgl_kembali)) ?> <!-- tanggal pinjam & kembali -->
</td>

<td>
<b><?= $rs->nama ?></b><br> <!-- nama anggota -->
NIS: <?= $rs->nis ?><br>
Kelas: <?= $rs->kelas ?>
</td>

<td class="text-right">
<?= $total > 0 ? 'Rp '.number_format($total,0,',','.') : '-' ?> <!-- tampilkan denda -->
</td>

<td class="text-center">

<?php if ($rs->status == 'dikembalikan'): ?> <!-- jika sudah kembali -->

<span class="badge badge-success">Dikembalikan</span>

<?php else: ?> <!-- jika masih dipinjam -->

<span class="badge badge-danger">Dipinjam</span>

<?php endif ?>

</td>

<td class="text-center">

<button class="btn btn-sm btn-primary"
onclick="pengembalian('<?= $rs->id ?>')"> <!-- buka modal pengembalian -->

<i class="fa fa-check"></i>

</button>

</td>

</tr>

<?php endforeach ?> <!-- akhir looping -->

</tbody>
</table>

</div>
</div>
</div>

</div>
</section>

<!-- ================= MODAL PENGEMBALIAN ================= -->
<div class="modal fade" id="modalPengembalian" tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h4 class="modal-title">
<i class="fa fa-book"></i> Form Pengembalian
</h4>

<button type="button" class="close text-white" data-dismiss="modal">
&times;
</button>

</div>

<div class="modal-body">

<div class="row">

<div class="col-md-4">

<form id="form-pengembalian">

<input type="hidden" id="peminjaman_id" name="peminjaman_id"> <!-- menyimpan id peminjaman -->

<div class="form-group">
<label>No Peminjaman</label>
<input type="text" class="form-control" id="no_pinjam" readonly>
</div>

<div class="form-group">
<label>Tgl Kembali</label>
<input type="date" class="form-control" id="tgl_kembali" readonly>
</div>

<div class="form-group">
<label>Tgl Pengembalian</label>
<input type="date"
class="form-control"
id="tgl_pengembalian"
name="tgl_pengembalian"
value="<?= date('Y-m-d') ?>"> <!-- default tanggal hari ini -->
</div>

<div class="form-group">
<label>Denda</label>
<input type="text"
class="form-control"
id="denda"
name="denda"
readonly> <!-- menampilkan denda -->
</div>

</form>

</div>

<div class="col-md-8">

<table class="table table-sm table-striped">

<thead class="text-center">

<tr>
<th>No</th>
<th>Detail Buku</th>
<th>Qty</th>
</tr>

</thead>

<tbody id="viewListBuku"></tbody> <!-- isi tabel dari ajax -->

</table>

</div>

</div>

</div>

<div class="modal-footer">

<button class="btn btn-primary" id="btn-simpan">
<i class="fa fa-save"></i> Proses Pengembalian
</button>

</div>

</div>

</div>

</div>

<script>

$(function(){ // dijalankan saat halaman siap

$('#DataTables').DataTable({responsive:true}); // aktifkan datatable

$('#btn-simpan').click(function(){ // event tombol simpan

let formData = new FormData($('#form-pengembalian')[0]); // ambil data form

$.ajax({

type:'POST', // metode kirim POST
url:'<?= site_url("back-end/pengembalian/save") ?>', // url simpan pengembalian
data:formData,
contentType:false,
processData:false,
dataType:'JSON',

success:function(res){

if(res.status){

$('#modalPengembalian').modal('hide'); // tutup modal

setTimeout(()=>location.reload(),300); // reload halaman

}

}

});

});

});

function pengembalian(id){ // fungsi buka modal

$.getJSON('<?= site_url("back-end/pengembalian/peminjaman/") ?>'+id,function(d){

$('#no_pinjam').val('ID-'+d.id); // isi nomor peminjaman

$('#peminjaman_id').val(d.id); // isi id peminjaman

$('#tgl_kembali').val(d.tgl_kembali); // isi tanggal kembali

hitung(d.tgl_kembali); // hitung denda

viewBuku(id); // tampilkan daftar buku

$('#modalPengembalian').modal('show'); // tampilkan modal

});

}

function hitung(tgl){ // fungsi menghitung denda

let tarif=5000; // tarif denda per hari

let a=new Date(tgl); // tanggal jatuh tempo

let b=new Date($('#tgl_pengembalian').val()); // tanggal pengembalian

let d=(b<=a)?0:Math.ceil((b-a)/(1000*3600*24))*tarif; // hitung selisih hari

$('#denda').val(d); // tampilkan denda

}

$('#tgl_pengembalian').on('change',function(){

hitung($('#tgl_kembali').val()); // hitung ulang jika tanggal berubah

});

function viewBuku(id){

$('#viewListBuku').load('<?= site_url("back-end/pengembalian/viewDetailPeminjaman/") ?>'+id); 
// mengambil detail buku yang dipinjam

}

</script>