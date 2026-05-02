<?php
include "Koneksi.php";

$nama = $_POST['nama'];
$email = $_POST['email'];  
$kepada = $_POST['kepada'];
$pesan = $_POST['pesan'];
$alamat = $_POST['alamat'];
$whatsapps = $_POST['whatsapps'];

//insert ke mysql
$query = mysqli_query($koneksi, "Insert into daftar_tamu (nama, email, tujuan, pesan, alamat, whatsapps) VALUES ('$nama', '$email', '$kepada', '$pesan', '$alamat', '$whatsapps')");

?>
<script>
    alert("Data Berhasil Disimpan");
    document.location = "index.php";
</script>