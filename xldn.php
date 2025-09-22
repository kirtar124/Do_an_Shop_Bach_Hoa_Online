<?php
session_start();
require_once "ketnoi.php";

$tendangnhap = trim($_POST['tdn'] ?? '');
$pass        = trim($_POST['mk'] ?? '');

/* Chuẩn UTF-8 */
$connect->set_charset("utf8mb4");

$stmt = $connect->prepare("SELECT hoten, tendangnhap, password, role FROM user WHERE tendangnhap=? LIMIT 1");
$stmt->bind_param("s", $tendangnhap);
$stmt->execute();
$stmt->bind_result($hoten, $tdn, $pw, $role);

if ($stmt->fetch() && $pass === $pw) { 
    // Demo: plain text. Thực tế nên password_hash/password_verify.
    $_SESSION['tendangnhap'] = $tdn;
    $_SESSION['hoten']       = $hoten;
    $_SESSION['role']        = $role ?: 'user';
    $_SESSION['last_activity'] = time();
    if ($_SESSION['role']=='admin'){
        header("Location: homepage.php");
    } else{
        header("Location: shop.php");
    }
    
    exit;
} else {
    echo "<script>alert('Sai tên đăng nhập hoặc mật khẩu');window.location.href='formdn.php';</script>";
}

$stmt->close();
$connect->close();
?>
