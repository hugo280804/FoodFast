<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli('localhost', 'root', '', 'foodfast');
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối DB']);
    exit;
}
$mysqli->set_charset("utf8mb4");

/* LẤY DỮ LIỆU */
$Ma     = $_POST['Ma'] ?? '';
$TieuDe = trim($_POST['TieuDe'] ?? '');
$MoTa   = trim($_POST['MoTa'] ?? '');

/* VALIDATE */
if ($TieuDe === '') {
    echo json_encode(['success' => false, 'message' => 'Thiếu tiêu đề']);
    exit;
}

/* UPLOAD ẢNH */
$HinhAnh = '';
if (isset($_FILES['HinhAnh']) && $_FILES['HinhAnh']['error'] === 0) {

    $ext = strtolower(pathinfo($_FILES['HinhAnh']['name'], PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allow)) {
        echo json_encode(['success'=>false,'message'=>'Ảnh không hợp lệ']);
        exit;
    }

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $HinhAnh = 'uploads/' . time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $HinhAnh);
}

/* SỬA */
if (!empty($Ma)) {

    if ($HinhAnh !== '') {
        $stmt = $mysqli->prepare(
            "UPDATE KhuyenMai SET TieuDe=?, MoTa=?, HinhAnh=? WHERE Ma=?"
        );
        $stmt->bind_param("sssi", $TieuDe, $MoTa, $HinhAnh, $Ma);
    } else {
        $stmt = $mysqli->prepare(
            "UPDATE KhuyenMai SET TieuDe=?, MoTa=? WHERE Ma=?"
        );
        $stmt->bind_param("ssi", $TieuDe, $MoTa, $Ma);
    }

    $stmt->execute();
}

/* THÊM */
else {

    $stmt = $mysqli->prepare(
        "INSERT INTO KhuyenMai (TieuDe, MoTa, HinhAnh) VALUES (?,?,?)"
    );
    $stmt->bind_param("sss", $TieuDe, $MoTa, $HinhAnh);
    $stmt->execute();

    $Ma = $stmt->insert_id;
}

echo json_encode([
    'success' => true,
    'Ma' => $Ma
]);
