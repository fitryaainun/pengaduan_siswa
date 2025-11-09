<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM pengaduan ORDER BY tgl_pengaduan DESC");
while ($row = mysqli_fetch_assoc($query)) {
    $status = $row['status'];
    $tanggal = date("d M Y", strtotime($row['tgl_pengaduan']));

    if ($status == 'selesai') {
        $ikon = '✔️'; $warna = 'purple'; $judul = 'Pengaduan Ditanggapi';
    } else if ($status == 'proses') {
        $ikon = '✅'; $warna = 'green'; $judul = 'Pengaduan Diverifikasi';
    } else if ($status == 'tolak') {
        $ikon = '❌'; $warna = 'red'; $judul = 'Pengaduan Ditolak';
    } else {
        $ikon = '🔔'; $warna = 'gray'; $judul = 'Pengaduan Masuk';
    }

    echo '
    <div class="notifikasi-item" style="display:flex;gap:10px;padding:10px;border-bottom:1px solid #eee;">
        <span style="color:'.$warna.'">'.$ikon.'</span>
        <div>
            <strong>'.$judul.'</strong><br>
            <span style="font-size:0.85em;color:#777;">Pengaduan tgl '.$tanggal.'</span>
        </div>
    </div>
    ';
}
?>
