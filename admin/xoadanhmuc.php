<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost","root","","foodfast");
if ($conn->connect_error) {
    die(json_encode(["success"=>false,"message"=>"Kết nối thất bại"]));
}

$id = $_GET['id'] ?? "";

if ($id == "") {
    die(json_encode(["success"=>false,"message"=>"Thiếu ID"]));
}

$stmt = $conn->prepare("DELETE FROM DanhMuc WHERE MaDM = ?");
$stmt->bind_param("i",$id);
$stmt->execute();

echo json_encode(["success"=>true]);
?>
