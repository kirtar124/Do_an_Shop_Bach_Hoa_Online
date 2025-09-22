 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        p{
            color: red;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #83a4d4, #b6fbff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            width: 300px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="submit"],
        input[type="reset"],
        input[type="button"] {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="button"] {
            background-color: #2196F3;
        }
        input[type="submit"]:hover,
        input[type="reset"]:hover,
        input[type="button"]:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    
    <form method="POST" action="xldn.php">
        <h2>ĐĂNG NHẬP</h2>
        <?php
        if(isset($_GET["timeout"])&&($_GET["timeout"]==='true')){
            echo '<p colo>Phiên đăng nhập của bạn đã kết thúc, vui lòng đăng nhập lại </p>';
        }
        ?>
        <label>Tên đăng nhập</label>
        <input type="text" name="tdn" required>
        <label>Mật khẩu</label>
        <input type="password" name="mk" required>
        <input type="submit" value="Đăng nhập">
        <input type="reset" value="Nhập lại">
        <input type="button" value="Trang đăng ký" onclick="window.location.href='formdk.php'">
    </form>
</body>
</html>