<?php
header('Content-Type: application/json; charset=utf-8');
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){ echo json_encode(['success'=>false,'message'=>'Kết nối thất bại']); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$id){ echo json_encode(['success'=>false,'message'=>'ID không hợp lệ']); exit; }

$sql = "DELETE FROM SanPham WHERE MaSP=$id";
if($conn->query($sql)){
    echo json_encode(['success'=>true]);
}else{
    echo json_encode(['success'=>false,'message'=>$conn->error]);
}
$conn->close();
?>
