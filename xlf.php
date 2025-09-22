 <?php
require_once "ketnoi.php";

$ht = $_POST["hoten"];
$tendangnhap = $_POST["tdn"];
$email = $_POST["email"];
$matkhau = $_POST["mk"];

$sql = "SELECT * FROM user WHERE tendangnhap = '$tendangnhap'";
$result = $connect->query($sql);
if ($result->num_rows > 0) {
    echo "<script> alert('Ten dang nhap da ton tai');  window.location.href ='formdk.php'; </script>" . $connect->error;
    
} else {
    $sql_query = "INSERT INTO user (hoten, tendangnhap, email, password) 
              VALUES ('$ht', '$tendangnhap', '$email', '$matkhau')";

if ($connect->query($sql_query) === TRUE) {
    echo "<script> alert('Dang ky thanh cong! Dang chuyen huong toi trang dang nhap'); </script>";

    echo "<script>setTimeout(function(){ window.location.href = 'formdn.php'; }, 1000);</script>";

} else {
    echo "<script> alert('Dang ky that bai'); </script>" . $connect->error;
}
}

$connect->close();
?>