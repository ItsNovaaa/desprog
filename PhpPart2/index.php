<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $listDosen = [
            'Elok nur Hamdana','Unggul Pamenang','Bagas Nugraha'
        ];
        foreach ($listDosen as $dosen) {
            echo $dosen;
            echo "<br>";
        }
        echo "<h1>List Dosen</h1>";
        echo $listDosen[0];
        echo "<br>";
        echo $listDosen[1];
        echo "<br>";        
        echo $listDosen[2]; 
        
    ?>
</body>
</html>