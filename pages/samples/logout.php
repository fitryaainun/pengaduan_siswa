<?php
// logout.php
session_start();
session_destroy();
echo "<script>
  sessionStorage.clear(); // Hapus data toast
  window.location.href = 'index.php';
</script>";
exit;

?>

