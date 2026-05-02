<?php
include "Koneksi.php";

$id=$_GET ['id'];
$query =mysqli_query($koneksi, "select * from daftar_tamu where Id='$id' ");
$data = mysqli_fetch_array($query);
?>
<h1>Silahkan ubah  Data Tamu</h1>
    <form action="edit_action.php" method="post">
        <table>
            <input type="hidden" name="id" value="<?php echo $data['Id']; ?>">
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" id="" value="<?php echo $data['Nama']; ?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" id="" value="<?php echo $data['Email']; ?>"></td>
            </tr>
            <tr>
                <td>Kepada</td>
                <td><input type="text" name="kepada" id="" value="<?php echo $data['Tujuan']; ?>"> </td>
            </tr>
            <tr>
                <td>Pesan</td>
                <td><textarea name="pesan" id="" cols="30" rows="3"><?php echo $data['pesan']; ?></textarea></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat" id="" cols="30" rows="3"><?php echo $data['Alamat']; ?></textarea></td>
            </tr>
            <tr>
                <td>Whatsapps</td>
                <td><input type="text" name="whatsapps" id="" value="<?php echo $data['Whatsapps']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Simpan"><input type="reset" value="Cancel">  </td>
            </tr>
        </table>