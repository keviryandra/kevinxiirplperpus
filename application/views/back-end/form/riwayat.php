<style>

/* ===== CARD PREMIUM ===== */
.card {
    border: none; /* menghilangkan border card */
    border-radius: 18px; /* membuat sudut card melengkung */
    background: #0f172a; /* warna background card */
    color: #e2e8f0; /* warna teks di dalam card */
    box-shadow: 0 15px 40px rgba(0,0,0,.4); /* bayangan card */
    overflow: hidden; /* agar isi tidak keluar dari card */
}

/* HEADER */
.card-header {
    background: linear-gradient(135deg,#1e293b,#0f172a); /* background gradasi */
    border-bottom: 1px solid rgba(255,255,255,.05); /* garis bawah header */
    padding: 18px 25px; /* jarak dalam header */
}

.card-title {
    margin: 0; /* hilangkan margin */
    font-weight: 600; /* teks tebal */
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
    background: #1e293b; /* warna header tabel */
    border: none; /* hilangkan border */
    text-align: center; /* teks tengah */
    font-weight: 600; /* tebal */
    font-size: 13px; /* ukuran font */
    color: #94a3b8; /* warna teks header */
}

.table tbody tr {
    transition: .3s; /* animasi hover */
}

.table tbody tr:hover {
    background: rgba(59,130,246,.08); /* warna saat hover */
}

.table td {
    border-color: rgba(255,255,255,.05); /* warna garis tabel */
    vertical-align: middle; /* posisi teks tengah vertikal */
    font-size: 13px; /* ukuran font */
}

/* ===== DENDA ===== */
.denda {
    font-weight: 600; /* teks tebal */
    color: #f87171; /* warna merah untuk denda */
}

/* ===== BADGE MODERN ===== */
.badge-success {
    background: rgba(34,197,94,.15); /* background hijau transparan */
    color: #22c55e; /* warna teks */
    border-radius: 20px; /* sudut bulat */
    padding: 6px 12px; /* jarak dalam */
}

.badge-danger {
    background: rgba(239,68,68,.15); /* background merah transparan */
    color: #ef4444; /* warna teks */
    border-radius: 20px; /* sudut bulat */
    padding: 6px 12px; /* jarak dalam */
}

/* ===== BUTTON MODERN ===== */
.btn-outline-primary {
    border: 1px solid #3b82f6; /* border biru */
    color: #3b82f6; /* warna teks */
    border-radius: 20px; /* sudut bulat */
    transition: .3s; /* animasi */
}

.btn-outline-primary:hover {
    background: #3b82f6; /* background biru saat hover */
    color: #fff; /* teks putih */
}

.btn-outline-danger {
    border: 1px solid #ef4444; /* border merah */
    color: #ef4444; /* warna teks */
    border-radius: 20px; /* sudut bulat */
}

.btn-outline-danger:hover {
    background: #ef4444; /* background merah saat hover */
    color: #fff; /* teks putih */
}

/* ===== MODAL ===== */
.modal-content {
    background: #0f172a; /* background modal */
    border-radius: 18px; /* sudut melengkung */
    border: 1px solid rgba(255,255,255,.05); /* border tipis */
    color: #e2e8f0; /* warna teks */
}

.modal-header {
    background: linear-gradient(135deg,#1e293b,#0f172a); /* header modal */
    border-bottom: 1px solid rgba(255,255,255,.05); /* garis bawah */
    color: #fff; /* warna teks */
}

.modal-title i {
    color: #3b82f6; /* warna icon judul modal */
}

/* ===== DATATABLE FIX ===== */
.dataTables_wrapper .dataTables_paginate .paginate_button {
    color: #cbd5e1 !important; /* warna pagination */
}

.dataTables_wrapper .dataTables_filter input {
    background: #1e293b; /* background input search */
    border: 1px solid rgba(255,255,255,.1); /* border input */
    color: #fff; /* warna teks */
    border-radius: 10px; /* sudut bulat */
    padding: 4px 10px; /* jarak dalam */
}

.dataTables_wrapper .dataTables_length select {
    background: #1e293b; /* background select */
    color: #fff; /* warna teks */
    border-radius: 8px; /* sudut bulat */
    border: 1px solid rgba(255,255,255,.1); /* border */
}

</style>

<?php
// View riwayat peminjaman buku
?>

<section class="content-header"> <!-- section utama halaman -->
    <div class="container-fluid"> <!-- container bootstrap -->

        <div class="card card-primary"> <!-- card utama -->
            <div class="card-header"> <!-- header card -->
                <h3 class="card-title">
                    <i class="fa fa-book"></i> Riwayat Peminjaman Buku <!-- judul -->
                </h3>
            </div>

            <div class="card-body"> <!-- isi card -->
                <div class="table-responsive"> <!-- tabel responsive -->
                    <table id="DataTables" class="table table-striped table-hover" style="width:100%"> <!-- tabel utama -->

                        <thead>
                            <tr>
                                <th>No</th> <!-- nomor -->
                                <th>No Peminjaman</th> <!-- id peminjaman -->
                                <th>Detail Anggota</th> <!-- data anggota -->
                                <th>Denda</th> <!-- kolom denda -->
                                <th>Status</th> <!-- status buku -->
                                <th>#</th> <!-- tombol aksi -->
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1; // nomor awal
                        foreach ($resultPeminjaman as $rs) { // loop data peminjaman
                        ?>

                            <tr>

                                <td class="text-center"><?= $no++ ?></td> <!-- nomor urut -->

                                <td class="text-center">
                                    <strong><?= $rs->id ?></strong><br> <!-- id peminjaman -->
                                    <small>
                                        Pinjam : <?= date('d-m-Y', strtotime($rs->tgl_pinjam)) ?><br> <!-- tanggal pinjam -->
                                        Kembali : <?= date('d-m-Y', strtotime($rs->tgl_kembali)) ?> <!-- tanggal kembali -->
                                    </small>
                                </td>

                                <td>
                                    <strong><?= $rs->nama ?></strong><br> <!-- nama anggota -->
                                    <small>
                                        NIS : <?= $rs->nis ?><br> <!-- nis -->
                                        Kelas : <?= $rs->kelas ?> <!-- kelas -->
                                    </small>
                                </td>

                                <td class="text-right">

                                <?php
                                if ($rs->status == 'dikembalikan') { // jika sudah dikembalikan

                                    if (isset($rs->denda) && $rs->denda > 0) { // jika ada denda
                                        echo '<span class="denda">Rp '.number_format($rs->denda,0,",",".").'</span>'; // tampilkan denda
                                    } else {
                                        echo '<span class="text-success">Rp 0</span>'; // jika tidak ada denda
                                    }

                                } else { // jika masih dipinjam

                                    $denda_per_hari = 5000; // tarif denda per hari
                                    $tgl_sekarang = date('Y-m-d'); // tanggal sekarang

                                    $jatuhTempo = new DateTime($rs->tgl_kembali); // tanggal jatuh tempo
                                    $dikembalikan = new DateTime($tgl_sekarang); // tanggal hari ini

                                    if ($dikembalikan <= $jatuhTempo) { // jika belum telat
                                        echo '<span class="text-success">Rp 0</span>'; // tidak ada denda
                                    } else {

                                        $selisih = $jatuhTempo->diff($dikembalikan)->days; // selisih hari
                                        $total = $selisih * $denda_per_hari; // total denda

                                        echo '<span class="denda">Rp '.number_format($total,0,",",".").'</span>'; // tampilkan denda
                                    }

                                }
                                ?>

                                </td>

                                <td class="text-center">

                                <?php if ($rs->status == "dikembalikan") { ?>

                                    <span class="badge badge-success">
                                        <i class="fa fa-check"></i> Dikembalikan <!-- status kembali -->
                                    </span>

                                <?php } else { ?>

                                    <span class="badge badge-danger">
                                        <i class="fa fa-clock"></i> Dipinjam <!-- status dipinjam -->
                                    </span>

                                <?php } ?>

                                </td>

                                <td class="text-center">

                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="viewBuku('<?= $rs->id ?>')"> <!-- tombol lihat detail -->
                                        <i class="fa fa-eye"></i> Detail
                                    </button>

                                    <?php if (
                                        $this->session->userdata('role') === 'admin' && // jika user admin
                                        $rs->status == 'dikembalikan' && // status sudah kembali
                                        isset($rs->denda) && $rs->denda > 0 // ada denda
                                    ): ?>

                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="hapusDenda('<?= $rs->id ?>')"> <!-- tombol hapus denda -->
                                            <i class="fa fa-trash"></i> Hapus Denda
                                        </button>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- ================= MODAL DETAIL BUKU ================= -->
<div class="modal fade" id="modalPengembalian"> <!-- modal popup -->
    <div class="modal-dialog modal-lg" style="max-width:85%"> <!-- ukuran modal -->
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fa fa-book-reader"></i> Detail Buku Dipinjam <!-- judul modal -->
                </h4>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span> <!-- tombol tutup -->
                </button>
            </div>

            <div class="modal-body">

                <div class="table-responsive">

                    <table class="table table-sm table-striped">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Detail Buku</th>
                                <th class="text-center">Qty</th>
                            </tr>
                        </thead>

                        <tbody id="viewListBuku"></tbody> <!-- data ajax masuk sini -->

                    </table>

                </div>

            </div>

        </div>
    </div>
</div>


<script>

$(document).ready(function () { // saat halaman siap

    $('#DataTables').DataTable({ // aktifkan plugin datatables
        paging: true, // aktifkan pagination
        ordering: false, // matikan sorting
        responsive: true // agar responsive
    });

});

function viewBuku(id) { // function melihat detail buku

    $.ajax({
        type: "GET", // method GET
        url: "<?= site_url('back-end/riwayat/viewBuku/') ?>" + id, // url controller
        success: function (data) { // jika berhasil
            $("#viewListBuku").html(data); // tampilkan data di tabel modal
            $("#modalPengembalian").modal('show'); // tampilkan modal
        }
    });

}

function hapusDenda(id) { // function hapus denda

    if (!confirm('Hapus denda peminjaman ini?')) return; // konfirmasi user

    $.ajax({

        type: 'POST', // method POST
        url: '<?= site_url("back-end/riwayat/clearDenda/") ?>' + id, // url hapus denda
        dataType: 'json', // response json

        success: function(res) {

            if (res.status) { // jika berhasil
                alert('Denda berhasil dihapus');
                location.reload(); // reload halaman
            } else {
                alert('Gagal menghapus denda');
            }

        }

    });

}

</script>