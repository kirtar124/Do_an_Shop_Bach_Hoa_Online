<?php
session_start(); require_once "ketnoi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: homepage.php"); exit(); }
$id = intval($_GET['id'] ?? 0);
$res = $connect->query("SELECT * FROM products WHERE id=$id");
if(!$res || $res->num_rows==0){ die("Không tìm thấy sản phẩm"); }
$product = $res->fetch_assoc();
?><!DOCTYPE html><html lang="vi"><head>
<meta charset="UTF-8"><title>Sửa sản phẩm</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{--bg:#0f172a;--card:#0b1220;--line:#1f2937;--text:#e5e7eb;--muted:#94a3b8;--accent:#22c55e;--primary:#3b82f6}
*{box-sizing:border-box}body{margin:0;background:linear-gradient(120deg,#0ea5e9,#6366f1,#a855f7);min-height:100vh;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
.wrap{max-width:720px;margin:40px auto;background:rgba(2,6,23,.65);border:1px solid #334155;border-radius:16px;color:var(--text);backdrop-filter:blur(6px);box-shadow:0 20px 50px rgba(0,0,0,.25)}
.header{display:flex;justify-content:space-between;align-items:center;padding:18px 22px;border-bottom:1px solid #334155}
h2{margin:0;font-size:18px}.form{padding:20px 22px;display:grid;grid-template-columns:1fr 1fr;gap:16px}.form .full{grid-column:1/-1}
label{font-size:13px;color:#cbd5e1;margin-bottom:6px;display:block}input,textarea{width:100%;padding:11px 12px;border-radius:10px;border:1px solid #334155;background:#0b1220;color:var(--text)}
textarea{min-height:120px;resize:vertical}.actions{display:flex;gap:10px;padding:18px 22px;border-top:1px solid #334155}
.btn{padding:10px 14px;border-radius:10px;border:1px solid transparent;color:white;text-decoration:none;cursor:pointer}
.btn-primary{background:var(--accent)}.btn-ghost{background:transparent;border-color:#334155;color:var(--text)}.btn:hover{opacity:.95;transform:translateY(-1px)}.btn:active{transform:translateY(0)}
.preview{padding:18px 22px;border-top:1px dashed #334155}.preview img{max-width:160px;border-radius:12px;border:1px solid #334155}
</style></head><body>
<div class="wrap">
  <div class="header"><h2>Sửa sản phẩm #<?= $product['id'] ?></h2><div><a class="btn btn-ghost" href="admin.php">← Quay lại</a><a class="btn btn-ghost" href="homepage.php">Trang chủ</a></div></div>
  <form class="form" action="product_save.php" method="post">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <div class="full"><label>Tên</label><input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required></div>
    <div><label>Giá (VND)</label><input type="number" name="price" value="<?= (int)$product['price'] ?>" min="0" required></div>
    <div><label>Tồn kho</label><input type="number" name="stock" value="<?= (int)$product['stock'] ?>" min="0" required></div>
    <div class="full"><label>Ảnh (URL)</label><input type="text" name="image" value="<?= htmlspecialchars($product['image']) ?>"></div>
    <div class="full"><label>Mô tả</label><textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea></div>
    <div class="actions"><button type="submit" class="btn btn-primary">Lưu</button><a class="btn btn-ghost" href="admin.php">Hủy</a></div>
  </form>
  <div class="preview">Ảnh xem trước:<br><?php if(!empty($product['image'])): ?><img src="<?= htmlspecialchars($product['image']) ?>" alt=""><?php endif; ?></div>
</div></body></html>
