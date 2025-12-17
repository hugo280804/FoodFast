<?php
header('Content-Type: application/json; charset=utf-8');

// Kết nối database
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode([
        'success' => false,
        'message' => 'Kết nối thất bại: ' . $conn->connect_error
    ]);
    exit;
}

// Query sản phẩm kèm danh mục
$sql = "SELECT sp.MaSP, sp.TenSP, sp.Gia, sp.Anh, dm.TenDM 
        FROM SanPham sp
        LEFT JOIN DanhMuc dm ON sp.MaDM = dm.MaDM";
$result = $conn->query($sql);

if(!$result){
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi query: ' . $conn->error
    ]);
    $conn->close();
    exit;
}

// Lấy dữ liệu sản phẩm
$products = [];
while($row = $result->fetch_assoc()){
    $products[] = [
        'id' => $row['MaSP'],
        'name' => $row['TenSP'],
        'price' => (int)$row['Gia'],
        'category' => $row['TenDM'] ?? 'Chưa phân loại',
        'image' => $row['Anh'] ? 'admin/img/products/' . $row['Anh'] : null
    ];
}

// Query danh mục
$sql_dm = "SELECT MaDM, TenDM FROM DanhMuc";
$result_dm = $conn->query($sql_dm);

$categories = [];
if($result_dm){
    while($row = $result_dm->fetch_assoc()){
        $categories[] = [
            'id' => $row['MaDM'],
            'name' => $row['TenDM']
        ];
    }
}

// Trả dữ liệu JSON
echo json_encode([
    'success' => true,
    'products' => $products,
    'categories' => $categories
]);

$conn->close();
?>
