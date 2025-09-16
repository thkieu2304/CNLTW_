<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm hiểu về các hàm về ngày tháng</title>
</head>
<body>
    <?php
        $date('w');
        $date('l');

        echo "Today is " . date("Y/m/d") . "<br>";
        echo "Today is" . date("Y.m.d") . "<br>";
        echo "Today is" . date("Y-m-d") . "<br>";
        echo "Today is" . date("l") ;
        ?>
</body>
</html>