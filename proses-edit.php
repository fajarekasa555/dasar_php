<?php
include("config.php");
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE calon_siswa SET nama='$nama', email='$email', alamat='$alamat', jenis_kelamin='$jk', agama='$agama' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: index.php?from=edit&status=sukses');
    }else{
        header('Location: index.php?from=edit&status=gagal');
    }
}


