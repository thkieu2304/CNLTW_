<?php
session_start();

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form đăng nhập bài 1</title>
</head>
<body>
        $name = ""; //mảng lưu họ tên
        $gender = ""; // mảng lưu các giới tính
        $hobby = ""; //mảng lưu các sở thích
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['hoten'] ??'';
            $gender = $_POST['gioitinh'] ?? [];
            $hobby =$_POST['sothich'] ?? [];
            echo "<h2>Kết quả bạn đã nhập:</h2>";
            echo "Họ tên: " 
        }
    <form action="bai_tap_1.php" method="GET">
        Name
        <input type="text" name="Tên"><br>
        Email
        <input type="text" name="Điền Email"><br>
        Giới tính
        <input type="radio" name="giới tính" value="Nam">Nam
        <input type="radio" name="giới tính" value="Nữ">Nữ <br>
        Môn học yêu thích <br>
        <input type="checkbox" name="Ngành học" value="Toan"> Toán <br>
        <input type="checkbox" name="Ngành học" value="Ly"> Lý <br>
        <input type="checkbox" name="Ngành học" value="Hoa"> Hóa <br>
        Nơi sinh
       <option value="VietNam">Việt Nam</option>
       <option value="Han">Hàn Quốc</option>
       <option value="JP">Nhật Bản</option>
    <input type="submit" value="GỞI">        
    </form>
</body>
</html>