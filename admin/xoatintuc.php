<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli('localhost','root','','foodfast');
if($mysqli->connect_error){
    echo json_encode(['success'=>false, 'msg'=>'Kết nối thất bại']);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if($id > 0){
    $stmt = $mysqli->prepare("DELETE FROM tintuc WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'msg'=>'ID không hợp lệ']);
}
?>
