<?php
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false]);
    exit;
}

$conn->set_charset('utf8mb4');

$sql = "SELECT Ma, TieuDe, MoTa, HinhAnh FROM KhuyenMai ORDER BY Ma DESC";
$result = $conn->query($sql);

$offers = [];

while($row = $result->fetch_assoc()){
    $offers[] = [
        'id'    => $row['Ma'],
        'title' => $row['TieuDe'],
        'desc'  => $row['MoTa'],
        'image' => $row['HinhAnh']
            ? 'admin/uploads/' . basename($row['HinhAnh'])
            : null
    ];
}

$conn->close();

echo json_encode($offers, JSON_UNESCAPED_UNICODE);
