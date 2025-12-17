<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false,'message'=>'Lỗi kết nối DB']);
    exit;
}

// Lấy dữ liệu POST
$madon = intval($_POST['madon'] ?? 0);
$status = $_POST['status'] ?? '';

if($madon <= 0 || $status === ''){
    echo json_encode(['success'=>false,'message'=>'Dữ liệu không hợp lệ']);
    exit;
}

// Cập nhật trạng thái
$stmt = $conn->prepare("UPDATE DonHang SET TrangThai=? WHERE Ma=?");
$stmt->bind_param("si", $status, $madon);

if($stmt->execute()){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Cập nhật thất bại']);
}

$stmt->close();
$conn->close();
?>
