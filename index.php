<?php
isset($_GET['from']) ? $from = $_GET['from'] : $from = '';
isset($_GET['status']) ? $status = $_GET['status'] : $status = '';
if($from == 'daftar' && $status == 'sukses'){
    echo "<script>alert('Pendaftaran Berhasil!');</script>";
}
if($from == 'edit' && $status == 'sukses'){
    echo "<script>alert('Data Berhasil Diubah!');</script>";
}
if($from == 'delete' && $status == 'sukses'){
    echo "<script>alert('Data Berhasil Dihapus!');</script>";
}
if($from == 'daftar' && $status == 'gagal'){
    echo "<script>alert('Pendaftaran Gagal!');</script>";
}
if($from == 'edit' && $status == 'gagal'){
    echo "<script>alert('Data Gagal Diubah!');</script>";
}
if($from == 'delete' && $status == 'gagal'){
    echo "<script>alert('Data Gagal Dihapus!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa Baru</title>
    <style>
        body {
            background-color: #f2f2f2;
        }
        .container{
            background-color: #f2f2f2;
            width: 100%;
            align-items: center;
            font-family: 'Courier New', Courier, monospace;
        }
        .layer {
            background-color: #fff;
            width: 50%;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid black;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
        }
        .link {
            text-align: center;
            display: grid;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="layer">
            <div class="header">
                <h3>Pendaftaran Mahasiswa Baru</h3>
                <h1>FAJAR BAHARU</h1>
            </div>
            <div class="menu">
                <div class="header">
                    <h3>Menu :</h3>
                </div>
                <div class="link">
                    <a href="./form-daftar.php">Daftar Baru</a>
                    <a href="./list-siswa.php">List Pendaftar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>