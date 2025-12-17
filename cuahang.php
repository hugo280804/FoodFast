<?php
// kết nối DB
$conn = new mysqli("localhost","root","","foodfast");
$sql = "SELECT * FROM cuahang";
$result = $conn->query($sql);

$stores = [];
while($row = $result->fetch_assoc()){
    $stores[] = $row;
}

echo json_encode([
    "success" => true,
    "stores" => $stores
]);
?>
