<?php
// karena mysql saya ada di server pribadi jadi saya pakai ip servernya
$nameserver = "192.168.2.2:3306";
$username = "web";
$password = "";
$mariadb = "db_mahasiswa";

$koneksi = mysqli_connect($nameserver, $username, $password, $mariadb);