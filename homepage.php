  <?php
session_start();

$timeout_duration = 1800;
if (!isset($_SESSION['hoten'])) {
    header("Location: formdn.php");
    exit();
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) >= $timeout_duration) {
    session_unset();
    session_destroy();
    echo "<script> 
         alert('Đã hết thời gian chờ, bạn sẽ được đăng xuất.'); 
         setTimeout(function() {
            window.location.href = 'formdn.php?timeout=true';
        }, 1000);
     </script>";
    exit();
}
$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang Chủ</title>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial;
            background-image: url("background.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: linear-gradient(to right, #83a4d4, #b6fbff);
            padding: 30px;
            width: 500px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        video {
            width: 350px;
            border: 4px solid #fff;
            border-radius: 10px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Chào mừng, <?php echo htmlspecialchars($_SESSION['hoten']); ?>!</h2>
        <p>Đây là trang chủ của bạn.</p>
        <video id="myVideo" autoplay muted>
            <source src="myvideo.mp4" type="video/mp4">

        </video>
        <p>Last activity: <span id="lastActivity"></span></p>
        <form action="logout.php" method="POST">
            <input type="submit" class="logout-btn" value="Đăng xuất">
             <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <button type="button" class="logout-btn" onclick="window.location.href='admin.php'">Admin</button>
    <?php endif; ?>
            <input type="button" class="logout-btn" id="umt" value="Bật tiếng">
            <input type="button" class="logout-btn" value="Cửa hàng" onclick="window.location.href='shop.php'">

        </form>
    </div>
    <script>
        const video = document.getElementById("myVideo");
        const button = document.getElementById("resetss");
        let reloadTimer = null;
        const lastActivityElem = document.getElementById('lastActivity');
        const now = new Date();
        const unmuteBtn = document.getElementById("umt");

        lastActivityElem.textContent = now.toLocaleString();

        function startReloadTimer() {
            if (reloadTimer) clearTimeout(reloadTimer);
            reloadTimer = setTimeout(() => {
                window.location.reload();
            }, 61000);
        }

        startReloadTimer();

        button.addEventListener("click", function () {
            video.currentTime = 0;
            video.play();
            lastActivityElem.textContent = new Date().toLocaleString();

            fetch('sto.php')
                .then(data => {
                    console.log('Session last_activity đã được cập nhật');
                    startReloadTimer();
                });
        });

        unmuteBtn.addEventListener("click", function () {
            video.muted = !video.muted;
            unmuteBtn.value = video.muted ? "Bật tiếng" : "Tắt tiếng";
        });

    </script>
</body>

</html