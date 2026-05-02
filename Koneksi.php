<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "buku_tamu";
    // Membuat koneksi ke database
    $koneksi = mysqli_connect($host, $user, $password, $database) or die("Koneksi gagal: " );
if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
    
?>