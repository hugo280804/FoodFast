<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli('localhost','root','','foodfast');
if($mysqli->connect_error){
    echo json_encode(['success'=>false, 'msg'=>'Kết nối thất bại']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if(empty($title) || empty($content)){
    echo json_encode(['success'=>false, 'msg'=>'Vui lòng nhập đầy đủ thông tin']);
    exit;
}

if($id > 0){
    // Sửa tin tức
    $stmt = $mysqli->prepare("UPDATE tintuc SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    $stmt->close();
} else {
    // Thêm mới
    $stmt = $mysqli->prepare("INSERT INTO tintuc(title, content, date_post) VALUES(?,?,CURDATE())");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    $stmt->close();
}

echo json_encode(['success'=>true]);
?>
