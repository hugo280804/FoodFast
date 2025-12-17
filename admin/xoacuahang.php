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

$id = $_GET['id'] ?? '';

if($id){
    $stmt = $conn->prepare("DELETE FROM cuahang WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo json_encode(["success"=>true]);
    } else {
        echo json_encode(["success"=>false, "message"=>$stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["success"=>false, "message"=>"ID không hợp lệ"]);
}

$conn->close();
?>
