<?php
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost","root","","foodfast");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Lỗi kết nối DB"]));
}

$id = $_POST['id'] ?? "";
$name = $_POST['name'] ?? "";

if ($name == "") {
    die(json_encode(["success" => false, "message" => "Tên danh mục không được trống"]));
}

if ($id == "") {
    // THÊM
    $stmt = $conn->prepare("INSERT INTO DanhMuc (TenDM) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    echo json_encode(["success" => true]);
} else {
    // SỬA
    $stmt = $conn->prepare("UPDATE DanhMuc SET TenDM = ? WHERE MaDM = ?");
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
}

$conn->close();
?>
