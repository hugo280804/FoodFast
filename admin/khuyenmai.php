<?php
header('Content-Type: application/json; charset=utf-8');
$mysqli = new mysqli('localhost','root','','foodfast');
if($mysqli->connect_error){
    echo json_encode(['success'=>false,'message'=>'Kết nối thất bại']);
    exit;
}

$mysqli->set_charset("utf8mb4");

$result = $mysqli->query("SELECT * FROM KhuyenMai ORDER BY Ma DESC");
$offers = [];
while($row = $result->fetch_assoc()){
    $offers[] = $row;
}

echo json_encode(['success'=>true,'promos'=>$offers]);

$mysqli->close();
?>
