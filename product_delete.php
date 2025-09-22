<?php
session_start(); require_once "ketnoi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: homepage.php"); exit(); }
$id=intval($_GET['id']??0); if($id>0){ $connect->query("DELETE FROM products WHERE id=$id"); } header("Location: admin.php"); exit();
