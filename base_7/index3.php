<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "data da do";
    }
}
?>

<html>
<head>
    <title>USK PASS TEST</title>
    <style>
            .bapak{
                display: flex;
                flex-direction: columb;
                gap: 5 px;
            }
            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
                padding: 5px;
            }
    </style>
</head>
<body>
    <h1> <?php echo cek_data('nama'); ?> </h1>
    <h1> <?php 
    if (cek_data('nilai') >= 80){
        if(cek_data('nilai') > 100){
            echo "dih anehhhhh masa nilainya ";
            echo cek_data('nilai');
        }else{
        echo "LULUS! nilai andaa ";
        echo cek_data('nilai');
        }
    }else{
        echo "TIDAK LULUUUUS!! nilai andaa ";
        echo cek_data('nilai');
    }
    ?> </h1>
    <hr>
    <form action="" method="get">
    <div class="bapak">
        <div class="nama">
         <label>Nama Lengkap</label>
         <input type="text" name="nama">
        </div>
        <div class="nilai">
         <label>Nilai</label>
         <input type="number" name="nilai">
        </div>
        <div class="lulus">
         <input type="submit" value="Cek Lulus">
        </div>
    </div>
    </form>  
</body>
</html>