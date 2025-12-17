<?php
header('Content-Type: application/json; charset=utf-8');

// Kết nối database
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false,'message'=>'Lỗi kết nối DB']);
    exit;
}
$conn->set_charset("utf8mb4");

// Lấy số điện thoại từ GET
$phone = trim($_GET['phone'] ?? '');
if(!$phone){
    echo json_encode(['success'=>false,'message'=>'Chưa nhập số điện thoại']);
    exit;
}

// Khớp gần đúng
$sql = "SELECT * FROM DonHang WHERE SDT LIKE ?";
$stmt = $conn->prepare($sql);
$phoneLike = "%$phone%";
$stmt->bind_param('s', $phoneLike);
$stmt->execute();
$res = $stmt->get_result();

$orders = [];
while($row = $res->fetch_assoc()){
    $orderId = $row['Ma']; // ID đơn hàng theo cột Ma

    // Lấy chi tiết sản phẩm
    $itemsSql = "SELECT * FROM donhang_chitiet WHERE MaDonHang = ?";
    $stmtItems = $conn->prepare($itemsSql);
    $stmtItems->bind_param('i', $orderId);
    $stmtItems->execute();
    $resItems = $stmtItems->get_result();

    $items = [];
    while($r = $resItems->fetch_assoc()){
        $items[] = [
            'name' => $r['SanPham'],
            'quantity' => (int)$r['SoLuong'],
            'total' => (float)$r['Gia'] * (int)$r['SoLuong']
        ];
    }

    $orders[] = [
        'id' => $orderId,
        'name' => $row['HoTen'],
        'address' => $row['DiaChi'],
        'phone' => $row['SDT'],
        'payment' => $row['PhuongThuc'],
        'note' => $row['GhiChu'],
        'status' => $row['TrangThai'],
        'created_at' => $row['NgayTao'],
        'total' => (float)$row['TongTien'],
        'items' => $items
    ];
}

echo json_encode(['success'=>true, 'orders'=>$orders]);
