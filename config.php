<?php
$conn = mysqli_connect("localhost","root","","petshop12");
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
