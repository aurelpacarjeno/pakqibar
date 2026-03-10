<?php
function angka(){
    echo 17; // echo itu menampilkan
}
function angka1(){
    return 17; //return itu berisi 17
}
$umur = 17;
// ANGKA1 JADI VARIABEL YANG ISINYA 17
if (angka () >= 17){
    //if (angka1 () >= 17){ [nanti gamuncul angka]
    echo " EA DPT KTP";
}else{
    echo " GAPUNYAAAA KTP"; 
}

function cek_data($target){
    if(isset($_GET[$target]) == true){
        echo $_GET[$target];
    }else{
        echo "data belum adaaa!!!";
    }
}
?>
<html>
    <head>
        <title>Function isset</title>
    </head>
    <body>
        <h1>isset</h1>
        <h3>isset = apakah sudah diset? </h3>
        <hr>
        <h1><?php cek_data ('nama'); ?></h1>
        <h1><?php cek_data ('umur'); ?></h1>
        <hr>
    <form action="" method="get">
        <label>Nama</label>
        <input type="text" name="nama">
        <label>Umur</label>
        <input type="text" name="umur">
        <input type="submit" value="submit yaa">
    </form>
</body>
</html>