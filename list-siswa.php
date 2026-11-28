<?php include("config.php") ?>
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
            width: 80%;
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
        .tabel table{
            width: 100%;
        }
        .tabel table th td{
            border:1px solid;  
            border-collapse: collapse;
            padding: 8px;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #D6EEEE;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="layer">
            <div class="header">
                <h3>List Mahasiswa Baru</h3>
            </div>
            <div class="tabel">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM calon_siswa";
                        $query = mysqli_query($db, $sql);
                        

                        while($siswa = mysqli_fetch_array($query)){
                            echo '<tr>
                                <td>'.$siswa["id"].'</td>
                                <td>'.$siswa["nama"].'</td>
                                <td>
                                    <div class="link">
                                        <a href="./form-edit.php?id='.$siswa['id'].'">Edit</a>
                                        <a href="./hapus.php?id='.$siswa['id'].'">Hapus</a>
                                    </div>
                                </td>
                            </tr>';
                        }
                        ?>
                    </tbody>


                </table>
            </div>
            <div class="menu">
                <div class="link">
                    <a href="./index.php">Kembali</a>
                    <a href="./form-daftar.php">Daftar Baru</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>