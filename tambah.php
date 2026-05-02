 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Tamu</title>
 </head>
 <body>
    <!--halaman cread !-->
    <h1>Silahkan isi  Data Tamu</h1>
    <form action="tambah_action.php" method="post">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" id=""></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" id=""></td>
            </tr>
            <tr>
                <td>Kepada</td>
                <td><input type="text" name="kepada" id=""></td>
            </tr>
            <tr>
                <td>Pesan</td>
                <td><textarea name="pesan" id="" cols="30" rows="3"></textarea></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat" id="" cols="30" rows="3"></textarea></td>
            </tr>
            <tr>
                <td>Whatsapps</td>
                <td><input type="text" name="whatsapps" id=""></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Simpan"><input type="reset" value="Cancel">  </td>
            </tr>
        </table>
 </body>
 </html>