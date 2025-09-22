 <?php
$host = "*";
$user = "*";
$pass = "*";
$dbname = "*";


$connect = new mysqli($host, $user, $pass, $dbname);

if ($connect->connect_error) {
    die("Kết nối thất bại: " . $connect->connect_error);
}
$connect->set_charset("utf8mb4");
?>
