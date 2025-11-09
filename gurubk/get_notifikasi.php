<?php
session_start();
include '../pages/samples/koneksi.php';

header('Content-Type: application/json');

// Ambil notifikasi terbaru
$query = mysqli_query($koneksi, "
    SELECT n.id_notifikasi, n.id_pengaduan, n.jenis, n.tgl_notifikasi, 
           p.nis, j.nama_jenis_pengaduan, s.nama
    FROM notifikasi n
    JOIN pengaduan p ON n.id_pengaduan = p.id_pengaduan
    JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
    JOIN siswa s ON s.nis = p.nis
    ORDER BY n.tgl_notifikasi DESC
    LIMIT 10
");

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = [
        'id_notifikasi' => $row['id_notifikasi'],
        'id_pengaduan' => $row['id_pengaduan'],
        'jenis' => strtolower(trim($row['jenis'])),
        'tgl' => date('d/m/Y H:i', strtotime($row['tgl_notifikasi'])),
        'nis' => $row['nis'],
        'nama_siswa' => $row['nama'],
        'jenis_pengaduan' => $row['nama_jenis_pengaduan']
    ];
}

foreach ($data as &$item) {
    switch ($item['jenis']) {
        case 'verifikasi':
            $item['label'] = 'Pengaduan Diverifikasi';
            $item['icon'] = 'check-circle';
            $item['color'] = 'success';
            break;
        case 'ditanggapi':
            $item['label'] = 'Pengaduan Ditanggapi';
            $item['icon'] = 'check-circle-outline';
            $item['color'] = 'primary';
            break;
        case 'ditolak':
            $item['label'] = 'Pengaduan Ditolak';
            $item['icon'] = 'close-circle';
            $item['color'] = 'danger';
            break;
        case 'reminder':
            $item['label'] = 'Reminder dari Admin';
            $item['icon'] = 'bell-ring';
            $item['color'] = 'warning';
            break;
        default:
            $item['label'] = 'Notifikasi';
            $item['icon'] = 'bell';
            $item['color'] = 'secondary';
    }
}

echo json_encode($data);
