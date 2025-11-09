<?php

if (isset($_GET['url']))
{
    $url=$_GET['url'];

    switch($url)
    {
        case 'daftar_pengaduan':
            include 'daftar_pengaduan.php';
            break;

        case 'edit_pengaduan':
            include 'edit_pengaduan.php';
            break;

        case 'lihat_guru':
            include 'lihat_guru.php';
            break;

        case 'tambah_gurubk':
            include 'tambah_gurubk.php';
            break;

        case 'edit_gurubk':
            include 'edit_gurubk.php';
            break;

        case 'data_siswa':
            include 'data_siswa.php';
            break;

        case 'tambah_siswa':
            include 'tambah_siswa.php';
            break;

        case 'edit_siswa':
            include 'edit_siswa.php';
            break;

    }
}
else
{
}
?>