<?php
session_start();
unset($_SESSION['nama']);
session_destroy();
header('location:../pages/samples/index2.php');
?>