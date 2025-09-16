<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tính tổng và hiển thị tổng các số nguyên từ 1 đến 100</h1>
    <?php
       
        $sum=0;
            for ( $i=1; $i<=100; $i++)
            {
            
                
                $sum+= $i;
            }
            echo "Xuất tổng và hiển thị tổng các số nguyên từ 1 đến 100 là $sum "." <br>";
            ?>
</body>
</html>