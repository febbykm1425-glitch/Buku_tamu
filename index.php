<?php
include "Koneksi.php";
?>

<h1>Daftar Tamu</h1>
<a href="tambah.php">Tambah Data Tamu</a><br></br>
<table border="1">
    <tr>
        <td>NO</td>
        <td>Nama</td>
        <td>Email</td>
        <td>Kepada</td>
        <td>Pesan</td>
        <td>Alamat</td>
        <td>Whatsapps</td>
        <td>Waktu</td>
        <td>Aksi</td>
    </tr>
    <?php
       $query =mysqli_query($koneksi, "select * from daftar_tamu");
       $no = 1;
       while ($data = mysqli_fetch_array($query)){
          echo" <tr> <td>".$no."</td>
                    <td>".$data['Nama']."</td>
                    <td>".$data['Email']."</td>
                    <td>".$data['Tujuan']."</td>
                    <td>".$data['pesan']."</td>
                    <td>".$data['Alamat']."</td>
                    <td>".$data['Whatsapps']."</td>
                    <td>".$data['Tanggal']."</td>
                    <td><a href='edit.php?id=".$data['Id']."'>Edit | <a href='delete.php?id=".$data['Id']."'>Hapus</a></td>
          </tr> ";   
          $no++;
       }
    
    ?>
</table>