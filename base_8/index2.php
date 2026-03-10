<?php include 'sistim.php'; ?>
<html>
<head>
    <title>Kalkulator Luas Lingkaran</title>
</head>
<body>
    <h1>Jari = <?= cek_data("jari"); ?> </h1>
    <h1>Luas = <?= luas_lingkaran("jari"); ?> </h1>
    <hr> 
    <form action="" method="get">
        <label>Jari</label>
        <input type="number" name="Jari">
        <br>
        <input type="submit" value="Jumlahkan">
    </form>
</body>
</html>