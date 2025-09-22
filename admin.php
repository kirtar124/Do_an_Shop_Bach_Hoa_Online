<?php
session_start();
require_once "ketnoi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: homepage.php"); exit(); }
$connect->set_charset("utf8mb4");
$result = $connect->query("SELECT id, name, price, stock, image FROM products ORDER BY id DESC");
?>
<!DOCTYPE html><html lang="vi"><head>
<meta charset="UTF-8"><title>Quản trị sản phẩm</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{--bg:#0f172a;--card:#111827;--muted:#94a3b8;--text:#e5e7eb;--line:#1f2937;--accent:#22c55e;--danger:#ef4444;--primary:#3b82f6}
*{box-sizing:border-box}body{margin:0;background:linear-gradient(120deg,#0ea5e9 0%,#6366f1 50%,#a855f7 100%);min-height:100vh;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
.container{max-width:1100px;margin:32px auto;background:rgba(17,24,39,.65);border:1px solid #334155;border-radius:18px;backdrop-filter:blur(6px);color:var(--text);box-shadow:0 20px 50px rgba(0,0,0,.25)}
.header{display:flex;justify-content:space-between;align-items:center;padding:18px 22px;border-bottom:1px solid #334155}
.title{font-weight:700;font-size:20px;letter-spacing:.3px}
.actions{display:flex;gap:10px}
.btn{padding:9px 14px;border-radius:10px;border:1px solid transparent;color:white;text-decoration:none;display:inline-flex;align-items:center;gap:8px;cursor:pointer}
.btn:hover{opacity:.95;transform:translateY(-1px)}.btn:active{transform:translateY(0)}
.btn-primary{background:var(--primary)}.btn-green{background:var(--accent)}.btn-danger{background:var(--danger)}.btn-ghost{background:transparent;border-color:#334155;color:var(--text)}
.table{width:100%;border-collapse:collapse}th,td{padding:14px;border-bottom:1px solid #334155;text-align:center}
th{color:#cbd5e1;font-weight:600;text-transform:uppercase;font-size:12px;letter-spacing:.5px;background:rgba(2,6,23,.35)}
tr:hover td{background:rgba(30,41,59,.35)}img.thumb{height:56px;width:56px;object-fit:cover;border-radius:10px;border:1px solid #334155}
.footer{padding:12px 22px;color:#94a3b8;font-size:12px;text-align:center}
</style></head><body>
<div class="container">
  <div class="header">
    <div class="title">Quản lý sản phẩm</div>
    <div class="actions">
      <a class="btn btn-ghost" href="homepage.php">← Về trang chủ</a>
      <a class="btn btn-green" href="product_add.php">+ Thêm sản phẩm</a>
    </div>
  </div>
  <div style="overflow:auto">
    <table class="table">
      <tr><th>ID</th><th>Ảnh</th><th>Tên</th><th>Giá (VND)</th><th>Tồn kho</th><th>Hành động</th></tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?php if(!empty($row['image'])): ?><img class="thumb" src="<?= htmlspecialchars($row['image']) ?>" alt="img"><?php endif; ?></td>
        <td style="text-align:left"><?= htmlspecialchars($row['name']) ?></td>
        <td><?= number_format((int)$row['price']) ?></td>
        <td><?= (int)$row['stock'] ?></td>
        <td>
          <a class="btn btn-primary" href="product_edit.php?id=<?= $row['id'] ?>">Sửa</a>
          <a class="btn btn-danger" href="product_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Xóa sản phẩm này?');">Xóa</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
  <div class="footer">© Admin module</div>
</div>
</body></html>
