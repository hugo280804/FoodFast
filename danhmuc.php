<?php
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error) die("Kết nối thất bại: ".$conn->connect_error);

$sql = "SELECT * FROM DanhMuc";
$result = $conn->query($sql);

if(!$result){
    die("Query lỗi: " . $conn->error);
}

$categories = [];
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $categories[] = $row;
    }
}

echo "<pre>";
print_r($categories);
echo "</pre>";

$conn->close();
?>
