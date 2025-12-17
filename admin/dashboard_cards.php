<?php
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false]);
    exit;
}

// Số sản phẩm
$res = $conn->query("SELECT COUNT(*) as total FROM SanPham");
$products = $res->fetch_assoc()['total'];

// Số danh mục
$res = $conn->query("SELECT COUNT(*) as total FROM DanhMuc");
$categories = $res->fetch_assoc()['total'];

// Số đơn hàng
$res = $conn->query("SELECT COUNT(*) as total FROM DonHang");
$orders = $res->fetch_assoc()['total'];

echo json_encode([
    'success' => true,
    'products' => $products,
    'categories' => $categories,
    'orders' => $orders
]);
$conn->close();
?>
