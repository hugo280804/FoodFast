<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "foodfast";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success"=>false, "message"=>"Kết nối DB thất bại"]);
    exit;
}

$id = $_POST['id'] ?? '';
$ten = $_POST['ten'] ?? '';
$sdt = $_POST['sdt'] ?? '';
$diachi = $_POST['diachi'] ?? '';
$vido   = floatval($_POST['vido']);
$kinhdo = floatval($_POST['kinhdo']);



if($ten == '' || $sdt == '' || $diachi == '' || $kinhdo == '' || $vido == ''){
    echo json_encode(["success"=>false, "message"=>"Vui lòng điền đầy đủ thông tin"]);
    exit;
}

if($id){ // sửa
    $stmt = $conn->prepare("UPDATE cuahang SET ten=?, sdt=?, diachi=?, kinhdo=?, vido=? WHERE id=?");
    $stmt->bind_param("sssssi", $ten, $sdt, $diachi, $kinhdo, $vido, $id);
} else { // thêm mới
    $stmt = $conn->prepare("INSERT INTO cuahang (ten, sdt, diachi, kinhdo, vido, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $ten, $sdt, $diachi, $kinhdo, $vido);
}

if($stmt->execute()){
    echo json_encode(["success"=>true]);
} else {
    echo json_encode(["success"=>false, "message"=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
