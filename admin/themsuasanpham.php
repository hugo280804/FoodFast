<?php
header('Content-Type: application/json; charset=utf-8');

// Kết nối DB
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false,'message'=>'Kết nối DB thất bại']);
    exit;
}

// Lấy dữ liệu POST
$id = $_POST['id'] ?? '';
$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$category = trim($_POST['category'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0); // thêm số lượng
$imageName = '';

// Upload ảnh nếu có
if(isset($_FILES['image']) && $_FILES['image']['error']===0){
    $folder = 'img/products/';
    if(!is_dir($folder)) mkdir($folder, 0777, true);
    $imageName = time().'_'.basename($_FILES['image']['name']);
    if(!move_uploaded_file($_FILES['image']['tmp_name'], $folder.$imageName)){
        echo json_encode(['success'=>false,'message'=>'Upload file thất bại']);
        exit;
    }
}

// Lấy MaDM từ tên danh mục
$res = $conn->query("SELECT MaDM FROM DanhMuc WHERE TenDM='".$conn->real_escape_string($category)."' LIMIT 1");
$row = $res->fetch_assoc();
$MaDM = $row['MaDM'] ?? null;

if(!$MaDM){
    echo json_encode(['success'=>false,'message'=>'Danh mục không tồn tại']);
    exit;
}

$MaDM = intval($MaDM);

if($id){ // UPDATE
    $id = intval($id);
    if($imageName){ // có ảnh mới
        $sql = "UPDATE SanPham SET TenSP=?, Gia=?, MaDM=?, Anh=?, SoLuong=? WHERE MaSP=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdisii", $name, $price, $MaDM, $imageName, $quantity, $id);
    }else{ // không có ảnh mới
        $sql = "UPDATE SanPham SET TenSP=?, Gia=?, MaDM=?, SoLuong=? WHERE MaSP=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdiis", $name, $price, $MaDM, $quantity, $id);
    }
}else{ // INSERT
    $sql = "INSERT INTO SanPham (TenSP, Gia, MaDM, Anh, SoLuong) VALUES (?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdisi", $name, $price, $MaDM, $imageName, $quantity);
}

// Thực thi
if($stmt->execute()){
    echo json_encode(['success'=>true]);
}else{
    echo json_encode(['success'=>false,'message'=>$stmt->error]);
}

$stmt->close();
$conn->close();

?>
