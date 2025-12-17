<?php
ini_set('display_errors', 0); // tắt hiển thị HTML lỗi
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli('localhost','root','','foodfast');
$mysqli->set_charset("utf8mb4");

if($mysqli->connect_error){
    echo json_encode(['success'=>false,'msg'=>'Kết nối DB thất bại']);
    exit;
}

$sql = "SELECT * FROM tintuc ORDER BY date_post DESC";
$res = $mysqli->query($sql);

if(!$res){
    echo json_encode(['success'=>false,'msg'=>'Lỗi truy vấn']);
    exit;
}

$news=[];
while ($row = $res->fetch_assoc()) {
    $news[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'description' => $row['content'], // sửa từ 'description' thành 'content'
        'date_post' => $row['date_post'],
       
    ];
}

echo json_encode(['success'=>true,'news'=>$news], JSON_UNESCAPED_UNICODE);
