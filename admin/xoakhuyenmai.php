<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli('localhost', 'root', '', 'foodfast');
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Kết nối DB thất bại']);
    exit;
}
$mysqli->set_charset("utf8mb4");

/* LẤY ID */
$Ma = $_GET['Ma'] ?? '';
if ($Ma === '') {
    echo json_encode(['success' => false, 'message' => 'Thiếu ID']);
    exit;
}

/* LẤY ẢNH ĐỂ XÓA FILE */
$stmt = $mysqli->prepare("SELECT HinhAnh FROM KhuyenMai WHERE Ma=?");
$stmt->bind_param("i", $Ma);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Khuyến mãi không tồn tại']);
    exit;
}

/* XÓA RECORD */
$stmt = $mysqli->prepare("DELETE FROM KhuyenMai WHERE Ma=?");
$stmt->bind_param("i", $Ma);

if ($stmt->execute()) {

    /* XÓA FILE ẢNH */
    if (!empty($row['HinhAnh']) && file_exists($row['HinhAnh'])) {
        unlink($row['HinhAnh']);
    }

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$mysqli->close();
