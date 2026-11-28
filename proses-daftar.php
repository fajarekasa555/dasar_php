<?php
include("config.php");
if(isset($_POST['daftar'])){
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO calon_siswa (nama, email, alamat, jenis_kelamin, agama) VALUES ('$nama', '$email', '$alamat', '$jk', '$agama')";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: index.php?from=daftar&status=sukses');
    }else{
        header('Location: index.php?from=daftar&status=gagal');
    }
}


