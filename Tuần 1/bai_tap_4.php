<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ngày tháng năm</title>
</head>
<body>
   <?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

$weekdayNames = [
    1 => 'Thứ 2',
    2 => 'Thứ 3',
    3 => 'Thứ 4',
    4 => 'Thứ 5',
    5 => 'Thứ 6',
    6 => 'Thứ 7',
    0 => 'Chủ nhật'
];

$now = new DateTime();
$w = (int)$now->format("w");   // CHÚ Ý: dùng "w" trong ngoặc kép thẳng
$weekday = $weekdayNames[$w];
$day = $now->format("j");
$month = $now->format("n");
$year = $now->format("Y");

echo "Hôm nay là $weekday, ngày $day tháng $month năm $year.";
 ?>
</body>
</html>