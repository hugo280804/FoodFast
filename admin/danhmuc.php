<?php
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "foodfast");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Kết nối thất bại"]));
}

$sql = "SELECT MaDM, TenDM FROM DanhMuc ORDER BY MaDM DESC";
$result = $conn->query($sql);

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        "id" => $row["MaDM"],
        "name" => $row["TenDM"]
    ];
}

echo json_encode(["success" => true, "categories" => $list]);

$conn->close();
?>
