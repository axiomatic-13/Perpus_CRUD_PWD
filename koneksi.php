<?php
$host = "localhost"; //ip server nya
$user = "root"; //username sql
$pass = ""; //kosongin aja gada login password di sql nya juga 
$db = "db_perpustakaan"; //nama db di laragon myqsli fadly

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Koneksi ke database gagal / tidak di temukan" . mysqli_connect_error());
}