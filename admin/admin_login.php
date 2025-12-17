<?php
session_start();

// Kết nối database
$host = "localhost";
$dbname = "foodfast";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

// ==== TẠO ADMIN MẶC ĐỊNH ====
$stmt = $conn->prepare("SELECT * FROM Admin WHERE Username='admin'");
$stmt->execute();
if($stmt->rowCount() == 0){
    $default_pass = password_hash("123456", PASSWORD_DEFAULT);
    $conn->prepare("INSERT INTO Admin (Username, Password, Ten) VALUES ('admin', ?, 'Administrator')")
         ->execute([$default_pass]);
}

// ==== XỬ LÝ ĐĂNG NHẬP ====
$message = '';
if(isset($_POST['login'])){
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM Admin WHERE Username=?");
    $stmt->execute([$username_input]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && password_verify($password_input, $admin['Password'])){
        $_SESSION['admin_id'] = $admin['Ma'];
        $_SESSION['admin_name'] = $admin['Ten'];

        // Chuyển thẳng sang admin.html
        echo "<script>window.location.href='admin.html';</script>";
        exit();
    } else {
        $message = "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập Admin - HG Bites</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}
body{display:flex;justify-content:center;align-items:center;height:100vh;background:#F3EDE5;}
.box{background:white;padding:50px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.2);width:400px;text-align:center;border:4px solid #5C3D2E;}
h2{font-size:26px;font-weight:700;color:#1A1A1A;margin-bottom:20px;}
input{width:100%;padding:15px;margin-bottom:18px;border:2px solid #A47148;border-radius:12px;font-size:16px;background:#FFF9F2;}
input:focus{border-color:#5C3D2E;outline:none;box-shadow:0 0 0 1px #5C3D2E;}
button{width:100%;padding:15px;background:#5C3D2E;color:white;border:none;border-radius:12px;font-size:18px;font-weight:600;cursor:pointer;}
button:hover{background:#4A3125;}
.message{color:#C8102E;font-weight:600;margin-bottom:15px;}
p{margin-top:15px;color:#555;font-size:14px;}
</style>
</head>
<body>

<div class="box">
    <h2>Đăng nhập Admin</h2>
    <?php if($message) echo "<div class='message'>$message</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit" name="login">Đăng nhập</button>
    </form>
    <p>Mặc định: admin / 123456</p>
</div>

</body>
</html>
