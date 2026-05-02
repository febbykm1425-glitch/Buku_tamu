<?php
include "Koneksi.php";
$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];  
$kepada = $_POST['kepada'];
$pesan = $_POST['pesan'];
$alamat = $_POST['alamat'];
$whatsapps = $_POST['whatsapps'];

//insert ke mysql
$query = mysqli_query($koneksi, "Update daftar_tamu set 
                        Nama='$nama', 
                        Email='$email',
                        Tujuan='$kepada',
                        pesan='$pesan',
                        Alamat='$alamat',
                        Whatsapps='$whatsapps' where Id='$id' ");
                        

?>
<script>
    alert("Update Data Berhasil Disimpan");
    document.location = "index.php";
</script>