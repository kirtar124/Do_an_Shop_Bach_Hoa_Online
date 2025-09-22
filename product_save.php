<?php
session_start(); require_once "ketnoi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: homepage.php"); exit(); }
$id=intval($_POST['id']??0); $name=trim($_POST['name']??''); $price=intval($_POST['price']??0); $stock=intval($_POST['stock']??0); $image=trim($_POST['image']??''); $desc=trim($_POST['description']??'');
if ($id>0){ $stmt=$connect->prepare("UPDATE products SET name=?, price=?, stock=?, image=?, description=? WHERE id=?"); $stmt->bind_param("siissi",$name,$price,$stock,$image,$desc,$id); }
else { $stmt=$connect->prepare("INSERT INTO products(name, price, stock, image, description) VALUES (?,?,?,?,?)"); $stmt->bind_param("siiss",$name,$price,$stock,$image,$desc); }
$stmt->execute(); $stmt->close(); header("Location: admin.php"); exit();
