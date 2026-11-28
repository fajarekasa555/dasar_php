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
        table {
            width: 100%;
        }
        table tr {
            width: 100%;
        }
        table td label{
            width: 30%;
            text-align: center;
        }
        table td input {
            width: 100%;
        }
        table td textarea {
            width: 100%;
        }
        .button {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="layer">
            <div class="header">
                <h3>Pendaftaran Mahasiswa Baru</h3>
            </div>
            <div class="form">
                <form action="proses-daftar.php" method="POST">
                    <table>
                        <tr>
                            <td>
                                <label for="nama">Nama</label>
                            </td>
                            <td>
                                <input type="text" id="nama" name="nama" required><br><br>
                            </td>     
                        </tr>
                        <tr>
                            <td>
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                            </td>
                            <td>
                                <label for="laki-laki">Laki laki</label>
                                <input type="radio" name="jenis_kelamin" value="Laki laki" id="laki-laki">
                                <label for="perempuan">Perempuan</label>
                                <input type="radio" name="jenis_kelamin" value="Perempuan" id="perempuan">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="agama">Agama</label>
                            </td>
                            <td>
                                <select name="agama" id="">
                                    <option value="islam">Islam</option>
                                    <option value="kristen">Kristen</option>
                                    <option value="hindu">Hindu</option>
                                    <option value="budha">Budha</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="email">Email</label>
                            </td>
                            <td>
                                <input type="email" id="email" name="email" required><br><br>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="alamat">Alamat</label>
                            </td>
                            <td>
                                <textarea id="alamat" name="alamat" required></textarea><br><br>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input class="button" type="submit" value="Daftar" name="daftar">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
            <div class="menu">
                <div class="link">
                    <a href="./index.php">Kembali</a>
                    <a href="./list-siswa.php">List Pendaftar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>