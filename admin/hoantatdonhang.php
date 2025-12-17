<?php
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo json_encode(['success'=>false,'message'=>'Lỗi DB']);
    exit;
}
$conn->set_charset("utf8mb4");

$madon  = (int)($_POST['madon'] ?? 0);
$status = $_POST['status'] ?? '';

if(!$madon || !$status){
    echo json_encode(['success'=>false,'message'=>'Thiếu dữ liệu']);
    exit;
}

/* 1️⃣ Lấy trạng thái cũ */
$res = $conn->query("SELECT TrangThai FROM DonHang WHERE Ma = $madon");
$row = $res->fetch_assoc();
$oldStatus = $row['TrangThai'] ?? '';

/* 2️⃣ Cập nhật trạng thái mới */
$conn->query("
    UPDATE DonHang 
    SET TrangThai = '$status'
    WHERE Ma = $madon
");

/* 3️⃣ CHỈ TRỪ KHO KHI:
      - trạng thái mới = Hoàn tất
      - trạng thái cũ != Hoàn tất (chống trừ 2 lần)
*/
if($status === 'Hoàn tất' && $oldStatus !== 'Hoàn tất'){

    $sql = "
        SELECT MaSanPham, SoLuong
        FROM donhang_chitiet
        WHERE MaDonHang = $madon
    ";
    $res = $conn->query($sql);

    while($item = $res->fetch_assoc()){
        $maSP = (int)$item['MaSanPham'];
        $sl   = (int)$item['SoLuong'];

        $conn->query("
            UPDATE SanPham
            SET SoLuong = GREATEST(SoLuong - $sl, 0)
            WHERE Ma = $maSP
        ");
    }
}

echo json_encode(['success'=>true]);
