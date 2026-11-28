<?php
include('config.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM calon_siswa WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: index.php?from=delete&status=sukses');
    } else {
        header('Location: index.php?from=delete&status=gagal');
    }
} else {
    die("Akses dilarang...");
}