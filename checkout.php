<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

// Kết nối database
$mysqli = new mysqli('localhost', 'root', '', 'foodfast');
if($mysqli->connect_error){
    echo json_encode(['success'=>false,'message'=>'Kết nối database thất bại']);
    exit;
}
$mysqli->set_charset("utf8mb4");

// Lấy dữ liệu JSON từ JS
$data = json_decode(file_get_contents('php://input'), true);

if(!$data || empty($data['cart']) || empty($data['fullname']) || empty($data['phone']) || empty($data['address'])){
    echo json_encode(['success'=>false,'message'=>'Dữ liệu không hợp lệ']);
    exit;
}

// Lấy thông tin
$fullname  = $mysqli->real_escape_string($data['fullname']);
$phone     = $mysqli->real_escape_string($data['phone']);
$address   = $mysqli->real_escape_string($data['address']);
$payment   = $mysqli->real_escape_string($data['payment']);
$orderType = $mysqli->real_escape_string($data['orderType'] ?? 'mang_ve');
$note      = $mysqli->real_escape_string($data['note'] ?? '');
$cart      = $data['cart'];
$lat       = floatval($data['lat'] ?? 0);
$lng       = floatval($data['lng'] ?? 0);
$storeLat  = floatval($data['storeLat'] ?? 0);
$storeLng  = floatval($data['storeLng'] ?? 0);

// Hàm tính khoảng cách km giữa 2 điểm
function calcDistance($lat1, $lng1, $lat2, $lng2){
    $R = 6371;
    $dLat = deg2rad($lat2-$lat1);
    $dLng = deg2rad($lng2-$lng1);
    $a = sin($dLat/2)**2 + cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLng/2)**2;
    return $R * 2 * atan2(sqrt($a), sqrt(1-$a));
}

// Tính tổng tiền
$subtotal = 0;
foreach($cart as $item){
    $subtotal += $item['price'] * $item['qty'];
}

// Tính phí ship
$shipping = 0;
if($orderType === "mang_ve" && $lat && $lng && $storeLat && $storeLng){
    $distance = calcDistance($lat, $lng, $storeLat, $storeLng);
    if($distance > 15){
        echo json_encode(['success'=>false,'message'=>'Quá xa, không giao']);
        exit;
    }
    $shipping = 20000; // ví dụ phí cố định
}

$total = $subtotal + $shipping;

// Transaction: lưu đơn hàng + chi tiết
$mysqli->begin_transaction();
try {
    $stmt = $mysqli->prepare("INSERT INTO DonHang (HoTen, SDT, DiaChi, PhuongThuc, GhiChu, TongTien, HinhThuc, NgayTao, TrangThai) VALUES (?,?,?,?,?,?,?,?,?)");
    $trangthai = "Chờ xác nhận";
    $ngaytao = date('Y-m-d H:i:s');
    $stmt->bind_param("sssssssss", $fullname, $phone, $address, $payment, $note, $total, $orderType, $ngaytao, $trangthai);
    $stmt->execute();
    $orderId = $stmt->insert_id;

    $stmt2 = $mysqli->prepare("INSERT INTO donhang_chitiet (MaDonHang, SanPham, Gia, SoLuong, Anh) VALUES (?,?,?,?,?)");
    foreach($cart as $item){
        $name  = $mysqli->real_escape_string($item['name']);
        $price = $item['price'];
        $qty   = $item['qty'];
        $img   = $mysqli->real_escape_string($item['image'] ?? '');
        $stmt2->bind_param("isiss", $orderId, $name, $price, $qty, $img);
        $stmt2->execute();
    }

    $mysqli->commit();

    echo json_encode([
        'success'=>true,
        'orderId'=>$orderId,
        'subtotal'=>$subtotal,
        'shipping'=>$shipping,
        'total'=>$total
    ]);

} catch(Exception $e){
    $mysqli->rollback();
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}

$stmt->close();
if(isset($stmt2)) $stmt2->close();
$mysqli->close();
?>
