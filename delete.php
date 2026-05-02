<?php
include "Koneksi.php";
$id = $_GET['id'];
$query = mysqli_query($koneksi, "Delete from daftar_tamu where Id='$id' ");

?>
<script>
    alert("Hapus Data Berhasil");
    document.location = "index.php";
</script>