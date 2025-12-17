<?php
$madon = intval($_GET['madon'] ?? 0); 
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo "<tr><td colspan='5'>Lỗi kết nối DB</td></tr>";
    exit;
}

// Join bảng donhang_chitiet và donhang để lấy ghi chú từ đơn hàng
$sql = "SELECT ct.Ma, ct.SanPham, ct.SoLuong, ct.Gia, ct.Anh, dh.GhiChu
        FROM donhang_chitiet ct
        LEFT JOIN donhang dh ON ct.MaDonHang = dh.Ma
        WHERE ct.MaDonHang = $madon";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $anh = !empty($row['Anh']) ? "uploads/{$row['Anh']}" : "no-image.png";
        $ghiChu = !empty($row['GhiChu']) ? $row['GhiChu'] : '-';
        echo "<tr>
                <td>{$row['Ma']}</td>
                <td>{$row['SanPham']}</td>
                <td>{$row['SoLuong']}</td>
                <td>{$ghiChu}</td>
                <td>".number_format($row['Gia'])."₫</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>Chưa có chi tiết đơn hàng</td></tr>";
}

$conn->close();
?>
