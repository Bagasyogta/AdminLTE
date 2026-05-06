<?php
include "koneksi.php";
$nama = $_POST['nama'];
$npm = $_POST['npm'];
$nilai = $_POST['nilai'];
$sql = "INSERT INTO mahasiswa (npm, nama, nilai) VALUES ('$npm', '$nama', '$nilai')";
$query = mysqli_query($koneksi, $sql);
if ($query) {
    header('Location: index.php');
} else{
    
}