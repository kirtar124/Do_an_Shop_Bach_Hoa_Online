<?php
session_start(); require_once "ketnoi.php";
if (!isset($_SESSION['hoten'])) { header("Location: formdn.php"); exit(); }
$connect->set_charset("utf8mb4");

$cart = $_SESSION['cart'] ?? [];
if (!$cart){ echo "<script>alert('Giỏ hàng trống');window.location='shop.php?view_cart=1';</script>"; exit; }

$need=[];
foreach($cart as $k=>$it){
  $pid = (int)($it['product_id'] ?? 0);
  if(!$pid && !empty($it['name'])){
    $name = $connect->real_escape_string($it['name']);
    $rs=$connect->query("SELECT id FROM products WHERE name='{$name}' LIMIT 1");
    if($rs && $r=$rs->fetch_assoc()) $pid=(int)$r['id'];
  }
  if(!$pid){ echo "<script>alert('Không xác định sản phẩm trong giỏ');window.location='shop.php?view_cart=1';</script>"; exit; }
  $qty=max(1,(int)($it['quantity']??1));
  $need[$pid]=($need[$pid]??0)+$qty;
}

$ids=implode(',', array_map('intval', array_keys($need)));
$res=$connect->query("SELECT id,name,price,stock FROM products WHERE id IN ($ids)");
$catalog=[]; while($row=$res->fetch_assoc()) $catalog[(int)$row['id']]=$row;

foreach($need as $pid=>$qty){
  if(!isset($catalog[$pid])){ echo "<script>alert('Sản phẩm không tồn tại');window.location='shop.php?view_cart=1';</script>"; exit; }
  if($qty>(int)$catalog[$pid]['stock']){
    $max=(int)$catalog[$pid]['stock']; $name=htmlspecialchars($catalog[$pid]['name']);
    echo "<script>alert('"+decodeURIComponent('{$name}')+" chỉ còn "+$max+" sản phẩm.');window.location='shop.php?view_cart=1';</script>"; exit;
  }
}

$total=0; foreach($need as $pid=>$qty){ $total += (int)$catalog[$pid]['price']*$qty; }
$hoten=$_SESSION['hoten']; $phone=$_SESSION['phone']??null; $address=$_SESSION['address']??null;
$stmt=$connect->prepare("INSERT INTO orders (hoten, phone, address, total_price, order_date) VALUES (?,?,?,?, NOW())");
$stmt->bind_param("sssi",$hoten,$phone,$address,$total); $stmt->execute(); $order_id=$stmt->insert_id; $stmt->close();

foreach($need as $pid=>$qty){
  $p=$catalog[$pid]; $name=$p['name']; $price=(int)$p['price'];
  $s=$connect->prepare("INSERT INTO order_details (order_id, product_id, product_name, price, quantity) VALUES (?,?,?,?,?)");
  $s->bind_param("iisii",$order_id,$pid,$name,$price,$qty); $s->execute(); $s->close();
  $connect->query("UPDATE products SET stock = stock - $qty WHERE id=$pid AND stock >= $qty");
  if($connect->affected_rows===0){ echo "<script>alert('Tồn kho thay đổi, vui lòng thử lại.');window.location='shop.php?view_cart=1';</script>"; exit; }
}

$_SESSION['cart']=[]; echo "<script>alert('Đặt hàng thành công!');window.location='order.php';</script>"; exit;
