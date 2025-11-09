<?php
if (isset($_GET['url']))
{
    $url=$_GET['url'];

    switch($url)
    {
       case 'data_admin':
            include 'data_admin.php';
            break;

        case 'tambah_admin':
            include 'tambah_admin.php';
            break;

        case 'edit_admin':
            include 'edit_admin.php';
            break;
    }
}
else
{
    
    
}
?>