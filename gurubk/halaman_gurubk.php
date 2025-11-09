<?php
if (isset($_GET['url']))
{
    $url=$_GET['url'];

    switch($url)
    {
        case 'pengaduan_masuk':
            include 'pengaduan_masuk.php';
            break;
        case 'detail_pengaduan':
            include 'detail_pengaduan.php';
            break;
        case 'tanggapi_list':
            include 'tanggapi_list.php';
            break;
           
    }
}
else
{
    
}
?>