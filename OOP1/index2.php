<?php include 'proses.php'; ?>
<html>
    <head>
        <title>OOP Sederhana</title>
    </head>
    <body>
        <h1><?= $cek->tampil_nama("nama"); ?></h1>
        <hr>
        <form action="" method="get">
            <label for="">Masukkan Nama</label>
            <input type="text" name="nama">
            <label for="">Masukkan umur</label>
            <input type="text" name="umur">
            <label for="">Masukkan Jenis Kelamin</label>
            <input type="text" name="jk">
        </form>
        <a href="index2.php">
            <button>bersihkan</button>
        </a>
    </body>
</html>