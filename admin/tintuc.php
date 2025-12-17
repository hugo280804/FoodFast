<?php
// Bật báo lỗi PHP
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Thiết lập header JSON
header('Content-Type: application/json; charset=utf-8');

// Kết nối database
$mysqli = new mysqli('localhost','root','','foodfast');

if($mysqli->connect_error){
    echo json_encode([
        'success' => false,
        'msg' => 'Kết nối thất bại: '.$mysqli->connect_error
    ]);
    exit;
}

// Kiểm tra truy vấn
$sql = "SELECT * FROM tintuc ORDER BY date_post DESC";
$res = $mysqli->query($sql);

if(!$res){
    echo json_encode([
        'success' => false,
        'msg' => 'Lỗi truy vấn: '.$mysqli->error,
        'sql' => $sql
    ]);
    exit;
}

// Lấy dữ liệu
$news = [];
while($row = $res->fetch_assoc()){
    $news[] = $row;
}

// Nếu bảng rỗng, thêm thông báo
if(empty($news)){
    echo json_encode([
        'success' => true,
        'news' => [],
        'msg' => 'Chưa có tin tức nào trong bảng'
    ]);
    exit;
}

// Trả JSON dữ liệu
echo json_encode([
    'success' => true,
    'news' => $news
]);
?>
