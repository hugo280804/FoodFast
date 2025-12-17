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

$result = $conn->query("SELECT * FROM cuahang ORDER BY created_at DESC");
$stores = [];
while($row = $result->fetch_assoc()){
    $stores[] = $row;
}

echo json_encode(["success"=>true, "stores"=>$stores]);

$conn->close();
?>
