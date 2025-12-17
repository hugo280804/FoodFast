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

// ===== ĐĂNG KÝ =====
if (isset($_POST['dangky'])) {
    $SDT = $_POST['SDT'];
    $HoTen = $_POST['HoTen'];
    $MatKhau = password_hash($_POST['MatKhau'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM nguoidung WHERE SDT = ?");
    $stmt->execute([$SDT]);

    if ($stmt->rowCount() > 0) {
        $tb = "Số điện thoại đã được đăng ký!";
    } else {
        $stmt = $conn->prepare("INSERT INTO nguoidung (SDT, HoTen, MatKhau) VALUES (?, ?, ?)");
        if ($stmt->execute([$SDT, $HoTen, $MatKhau])) {
            $tb = "Đăng ký thành công! Hãy đăng nhập.";
        } else {
            $tb = "Đăng ký thất bại!";
        }
    }
}

// ===== ĐĂNG NHẬP =====
if (isset($_POST['dangnhap'])) {
    $SDT = $_POST['SDT'];
    $MatKhau = $_POST['MatKhau'];

    $stmt = $conn->prepare("SELECT * FROM nguoidung WHERE SDT = ?");
    $stmt->execute([$SDT]);
    $nguoidung = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($nguoidung && password_verify($MatKhau, $nguoidung['MatKhau'])) {
        $_SESSION['Ma'] = $nguoidung['Ma'];
        $_SESSION['HoTen'] = $nguoidung['HoTen'];

       echo "<script>
    localStorage.setItem('hg_user', JSON.stringify({
        id: {$nguoidung['Ma']},
        name: '". addslashes($nguoidung['HoTen']) ."'
    }));
    window.location.href = 'index.html';
</script>";

        exit();
    } else {
        $tb = "Số điện thoại hoặc mật khẩu không đúng!";
    }
}

// ===== ĐĂNG XUẤT =====
// ===== ĐĂNG XUẤT =====
if (isset($_GET['logout'])) {
    session_destroy();
    echo "<script>
        localStorage.removeItem('hg_user');
        window.location.href='index.html';
    </script>";
    exit();
}

?>


<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập / Đăng ký</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}

    body{
        background:#F3EDE5;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }

    .box{
        background:white;
        width:480px;
        padding:50px;
        border-radius:20px;
        box-shadow:0 10px 40px rgba(0,0,0,0.2);
        text-align:center;
        border:4px solid #5C3D2E;
    }

    .logo{
        width:120px;
        margin-bottom:10px;
        filter:brightness(0) saturate(100%) invert(18%) sepia(22%) saturate(900%) hue-rotate(350deg);
    }

    h2{
        font-size:26px;
        font-weight:700;
        color:#1A1A1A;
        margin-bottom:8px;
    }

    p{
        color:#5C3D2E;
        font-size:15px;
        margin-bottom:30px;
    }

    input{
        width:100%;
        padding:15px;
        margin-bottom:18px;
        border:2px solid #A47148;
        border-radius:12px;
        font-size:16px;
        background:#FFF9F2;
        color:#1A1A1A;
    }

    input:focus{
        border-color:#5C3D2E;
        box-shadow:0 0 0 1px #5C3D2E;
        outline:none;
    }

    button{
        width:100%;
        padding:15px;
        background:#5C3D2E;
        color:white;
        border:none;
        font-size:18px;
        border-radius:12px;
        cursor:pointer;
        font-weight:600;
        margin-top:5px;
    }
    button:hover{
        background:#4A3125;
    }

    .bottom-link{
        margin-top:25px;
        font-size:15px;
        color:#333;
    }

    .bottom-link a{
        color:#A47148;
        font-weight:700;
        cursor:pointer;
        text-decoration:none;
    }

    .message{
        margin-top:15px;
        color:#C8102E;
        font-size:15px;
        font-weight:600;
    }

</style>
</head>
<body>

<div class="box">

    <?php if(isset($_SESSION['HoTen'])) { ?>

        <img src="https://www.freepnglogos.com/uploads/coffee-logo-png/coffee-logo-png-0.png" class="logo">

        <h2>Xin chào, <?= $_SESSION['HoTen'] ?> </h2>
        <p>Chúc bạn một ngày tuyệt vời!</p>

        <br>
        <a href="?logout=1" style="font-weight:700;color:#C8102E;text-decoration:none;font-size:16px;">
            Đăng xuất
        </a>

    <?php } else { ?>

        <img src="https://www.freepnglogos.com/uploads/coffee-logo-png/coffee-logo-png-0.png" class="logo">

        <h2 id="title">Đăng nhập</h2>
        <p id="desc">Sử dụng số điện thoại để tiếp tục</p>

        <!-- FORM LOGIN -->
        <form method="POST" id="form-login">
            <input type="text" name="SDT" placeholder="Số điện thoại" required>
            <input type="password" name="MatKhau" placeholder="Mật khẩu" required>
            <button type="submit" name="dangnhap">Đăng nhập</button>
        </form>

        <!-- FORM REGISTER -->
        <form method="POST" id="form-register" style="display:none;">
            <input type="text" name="SDT" placeholder="Số điện thoại" required>
            <input type="text" name="HoTen" placeholder="Họ và tên" required>
            <input type="password" name="MatKhau" placeholder="Mật khẩu" required>
            <button type="submit" name="dangky">Đăng ký</button>
        </form>

        <?php if(isset($tb)) echo "<div class='message'>$tb</div>"; ?>

        <div class="bottom-link">
            <span id="toggle-text">Chưa có tài khoản?</span>
            <a id="toggle-link">Tạo tài khoản</a>
        </div>

    <?php } ?>

</div>

<script>
const formLogin = document.getElementById("form-login");
const formRegister = document.getElementById("form-register");
const toggleLink = document.getElementById("toggle-link");
const toggleText = document.getElementById("toggle-text");
const title = document.getElementById("title");
const desc = document.getElementById("desc");

toggleLink.onclick = () => {
    if (formLogin.style.display !== "none") {
        formLogin.style.display = "none";
        formRegister.style.display = "block";
        title.innerText = "Tạo tài khoản";
        desc.innerText = "Điền thông tin để đăng ký";
        toggleText.innerText = "Đã có tài khoản?";
        toggleLink.innerText = "Đăng nhập";
    } else {
        formLogin.style.display = "block";
        formRegister.style.display = "none";
        title.innerText = "Đăng nhập";
        desc.innerText = "Sử dụng số điện thoại để tiếp tục";
        toggleText.innerText = "Chưa có tài khoản?";
        toggleLink.innerText = "Tạo tài khoản";
    }
};

</script>

</body>
</html>
