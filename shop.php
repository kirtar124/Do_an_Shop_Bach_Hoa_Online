<?php
session_start();

function cart_total_count(): int {
    if (empty($_SESSION['cart'])) return 0;
    $sum = 0;
    foreach ($_SESSION['cart'] as $it) { $sum += max(1,(int)($it['quantity']??1)); }
    return $sum;
}

require_once "ketnoi.php";
if (method_exists($connect,'set_charset')) { $connect->set_charset('utf8mb4'); }

// Bắt buộc đăng nhập
if (!isset($_SESSION['hoten'])) { header("Location: formdn.php"); exit(); }

// Khởi tạo giỏ
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

/* ================== ADD TO CART (POST reliably) ================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantity'] ?? 1));

    if ($pid > 0) {
        $rs = $connect->query("SELECT id, name, price, image, stock FROM products WHERE id=$pid");
        if ($rs && $p = $rs->fetch_assoc()) {
            $key = 'id:'.$pid;
            $already = isset($_SESSION['cart'][$key]) ? (int)$_SESSION['cart'][$key]['quantity'] : 0;
            $can = max(0, (int)$p['stock'] - $already);
            if ($qty > $can) $qty = $can;
            if ($qty > 0) {
                if (isset($_SESSION['cart'][$key])) {
                    $_SESSION['cart'][$key]['quantity'] += $qty;
                } else {
                    $_SESSION['cart'][$key] = [
                        'product_id'=>$pid,
                        'name'=>$p['name'],
                        'price'=>(int)$p['price'],
                        'image'=>$p['image'],
                        'quantity'=>$qty
                    ];
                }
            } else {
                $_SESSION['flash'] = "Số lượng vượt quá tồn kho.";
            }
        } else {
            $_SESSION['flash'] = "Không tìm thấy sản phẩm.";
        }
    } else {
        $_SESSION['flash'] = "Thiếu thông tin sản phẩm.";
    }
    header("Location: shop.php?view_cart=1", true, 303); // PRG pattern
    exit();
}

/* ================== CHECKOUT ================== */
if (isset($_GET['confirm_order'])) {
    if (empty($_SESSION['cart'])) {
        echo "<script>alert('Giỏ hàng trống.');window.location='shop.php';</script>";
        exit();
    }

    $need = [];
    foreach ($_SESSION['cart'] as $it) {
        $pid = (int)($it['product_id'] ?? 0);
        if ($pid <= 0) continue;
        $q = max(1,(int)($it['quantity'] ?? 1));
        $need[$pid] = ($need[$pid] ?? 0) + $q;
    }
    if (!$need) { echo "<script>alert('Không xác định sản phẩm trong giỏ.');window.location='shop.php?view_cart=1';</script>"; exit; }

    $ids = implode(',', array_map('intval', array_keys($need)));
    $res = $connect->query("SELECT id, name, price, stock FROM products WHERE id IN ($ids)");
    $catalog = [];
    while ($row = $res->fetch_assoc()) $catalog[(int)$row['id']] = $row;

    foreach ($need as $pid=>$qty) {
        if (!isset($catalog[$pid])) { echo "<script>alert('Sản phẩm không tồn tại.');window.location='shop.php?view_cart=1';</script>"; exit; }
        if ($qty > (int)$catalog[$pid]['stock']) {
            $max=(int)$catalog[$pid]['stock']; $ten=htmlspecialchars($catalog[$pid]['name']);
            echo "<script>alert('{$ten} chỉ còn {$max} sản phẩm.');window.location='shop.php?view_cart=1';</script>"; exit;
        }
    }

    $total_price = 0;
    foreach ($need as $pid=>$qty) $total_price += (int)$catalog[$pid]['price'] * $qty;

    $hoten = $_SESSION['hoten'];
    $stmt = $connect->prepare("INSERT INTO orders (hoten, total_price, order_date) VALUES (?, ?, NOW())");
    $stmt->bind_param("si", $hoten, $total_price);
    $stmt->execute(); $order_id = $stmt->insert_id; $stmt->close();

    foreach ($need as $pid=>$qty) {
        $p = $catalog[$pid];
        $s = $connect->prepare("INSERT INTO order_details (order_id, product_id, product_name, price, quantity) VALUES (?,?,?,?,?)");
        $price = (int)$p['price']; $name = $p['name'];
        $s->bind_param("iisii", $order_id, $pid, $name, $price, $qty);
        $s->execute(); $s->close();

        $connect->query("UPDATE products SET stock = stock - $qty WHERE id=$pid AND stock >= $qty");
        if ($connect->affected_rows === 0) {
            echo "<script>alert('Tồn kho thay đổi, vui lòng thử lại.');window.location='shop.php?view_cart=1';</script>"; exit;
        }
    }

    $_SESSION['cart'] = [];
    echo "<script>alert('Đặt hàng thành công!');window.location='order.php';</script>"; exit;
}

if (isset($_GET['reset_cart'])) { $_SESSION['cart'] = []; header("Location: shop.php"); exit(); }

$show_cart = isset($_GET['view_cart']);
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop</title>
  <style>
    :root{
      --bg:#0b1220; --card:#0f172a; --muted:#94a3b8; --text:#e5e7eb;
      --accent:#22c55e; --danger:#ef4444; --primary:#3b82f6; --border:#1f2937;
    }
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(120deg,#0ea5e9 0%,#6366f1 50%,#a855f7 100%);min-height:100vh;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;display:flex;flex-direction:column}
    .shell{max-width:1200px;margin:24px auto;padding:0 16px;flex:1}
    .bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
    .brand{display:flex;gap:12px;align-items:center}
    .brand img{height:48px;border-radius:12px;border:1px solid var(--border)}
    h1{color:var(--text);font-size:22px;margin:0}
    .navbtn{padding:8px 12px;border-radius:10px;border:1px solid #334155;background:rgba(2,6,23,.45);color:var(--text);text-decoration:none;margin-right:8px}
    .navbtn:hover{background:rgba(2,6,23,.65)}
    .cartbtn{padding:8px 12px;border-radius:10px;border:1px solid transparent;background:#ef4444;color:white;cursor:pointer}
        /* GRID 1-2-3-4 cột */
    .grid{display:grid;gap:16px}
    @media (max-width:639px){.grid{grid-template-columns:1fr}}
    @media (min-width:640px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media (min-width:992px){.grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media (min-width:1280px){.grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
    .card{background:rgba(2,6,23,.65);border:1px solid var(--border);border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.25);color:var(--text);display:flex;flex-direction:column;overflow:hidden}
    .thumb{height:180px;background:#0b1220;display:flex;align-items:center;justify-content:center}
    .thumb img{max-width:100%;max-height:100%;object-fit:contain}
    .info{padding:14px;display:flex;flex-direction:column;gap:8px;flex:1}
    .name{font-weight:600;min-height:44px}
    .price{color:#f59e0b;font-weight:700}
    .row{display:flex;gap:8px;align-items:center;margin-top:auto}
    .qty{flex:1;border:1px solid #334155;background:#0b1220;border-radius:10px;padding:8px;color:var(--text)}
    .add{flex:2;padding:10px;border-radius:10px;background:var(--accent);border:0;color:white;cursor:pointer}
    .add:hover{filter:brightness(.95);transform:translateY(-1px)}
    /* modal */
    .modal{display:<?= $show_cart?'flex':'none' ?>;position:fixed;inset:0;background:rgba(0,0,0,.45);align-items:center;justify-content:center;padding:16px}
    .panel{width:min(560px,96vw);background:#0b1220;border:1px solid #334155;border-radius:16px;color:var(--text);box-shadow:0 20px 50px rgba(0,0,0,.4);padding:18px}
    .panel h3{margin:0 0 10px}
    .list{list-style:none;margin:0 0 12px;padding:0;border:1px dashed #334155;border-radius:12px;max-height:340px;overflow:auto}
    .list li{display:flex;justify-content:space-between;padding:10px 12px;border-bottom:1px dashed #334155}
    .list li:last-child{border-bottom:0}
    .actions{display:flex;gap:10px;justify-content:flex-end}
    .btn{padding:10px 14px;border-radius:10px;border:1px solid transparent;color:white;cursor:pointer}
    .btn-danger{background:var(--danger)} .btn-primary{background:var(--primary)} .btn-ghost{background:transparent;border-color:#334155;color:var(--text)}
    /* footer */
    .footer{margin-top:24px;background:rgba(2,6,23,.65);border-top:1px solid #334155;color:#cbd5e1}
    .footwrap{max-width:1200px;margin:0 auto;padding:18px 16px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px}
    .footwrap a{color:#93c5fd;text-decoration:none}
    .footwrap a:hover{text-decoration:underline}
  </style>
</head>
<body>
  <div class="shell">
    <div class="bar">
      <div class="brand">
        <img src="https://i.pinimg.com/736x/fe/25/4d/fe254d40961bb7551b1472de8b579e10.jpg" alt="logo">
        <h1>Trang Mua Hàng</h1>
      </div>
      <div>
        <a class="navbtn" href="homepage.php">Trang Chủ</a>
        <a class="navbtn" href="order.php">Lịch sử đặt hàng</a>
        <button id="cart-btn" class="cartbtn" onclick="window.location.href='?view_cart=1'">
          Giỏ Hàng (<span id="cart-count"><?= cart_total_count(); ?></span>)
        </button>
        <a class="navbtn" href="logout.php">Đăng Xuất</a>
      </div>
    </div>

    <?php if ($flash): ?>
      <div style="max-width:1200px;margin:0 auto 12px auto;color:#fee2e2;background:#7f1d1d;padding:10px 14px;border-radius:10px;border:1px solid #fecaca">
        <?= htmlspecialchars($flash) ?>
      </div>
    <?php endif; ?>

    <div class="grid">
      <?php
      $products = [];
      $__res = $connect->query("SELECT id, name, price, image, stock FROM products ORDER BY id DESC");
      if ($__res) while ($__row = $__res->fetch_assoc()) $products[] = $__row;
      foreach ($products as $p): ?>
        <form method="POST" class="card" action="shop.php">
          <div class="thumb"><img src="<?= htmlspecialchars($p['image']) ?>" alt=""></div>
          <div class="info">
            <div class="name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="price"><?= number_format((int)$p['price']) ?> đ</div>
            <div class="row">
              <input class="qty" type="number" name="quantity" value="1" min="1" max="<?= (int)$p['stock'] ?>" oninput="if(this.value>this.max)this.value=this.max; if(this.value<1)this.value=1;">
              <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
              <button class="add" type="submit" name="add_to_cart" value="1">Thêm vào giỏ</button>
            </div>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="modal">
    <div class="panel">
      <h3>Giỏ Hàng</h3>
      <ul class="list">
        <?php
        $tong_gia = 0;
        if (empty($_SESSION['cart'])) {
          echo '<li><span>Giỏ hàng trống</span><span></span></li>';
        } else {
          foreach ($_SESSION['cart'] as $item) {
            $line = (int)$item['price'] * (int)$item['quantity'];
            $tong_gia += $line;
            echo '<li><span>'.htmlspecialchars($item['name']).' × '.(int)$item['quantity'].'</span><span>'.number_format($line).' đ</span></li>';
          }
        }
        ?>
      </ul>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
        <div>Tổng cộng:</div><div style="font-weight:700;color:#f59e0b"><?= number_format($tong_gia) ?> đ</div>
      </div>
      <div class="actions">
        <button class="btn btn-danger" onclick="window.location.href='?reset_cart=1'">Reset giỏ</button>
        <button class="btn btn-ghost" onclick="document.querySelector('.modal').style.display='none'">Đóng</button>
        <button class="btn btn-primary" onclick="window.location.href='?confirm_order=1'">Đặt hàng</button>
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="footwrap">
      <div>© <?= date('Y') ?> Shop Demo — Build by Kiệm</div>
      <div>
        <a href="homepage.php">Trang chủ</a> ·
        <a href="order.php">Đơn hàng</a> ·
        <a href="admin.php">Admin</a>
      </div>
    </div>
  </footer>
</body>
</html>
<?php $connect->close(); ?>
