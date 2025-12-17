<?php
// Kết nối database
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){
    echo "<tr><td colspan='11'>Lỗi kết nối DB</td></tr>";
    exit;
}
$conn->set_charset("utf8mb4"); // Hiển thị tiếng Việt

$sql = "SELECT * FROM DonHang ORDER BY NgayTao DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        // Chuẩn hóa dữ liệu
        $ma         = $row['Ma'];
        $hoten      = htmlspecialchars($row['HoTen'], ENT_QUOTES);
        $sdt        = htmlspecialchars($row['SDT'], ENT_QUOTES);
        $diachi     = htmlspecialchars($row['DiaChi'], ENT_QUOTES);
        $phuongThuc = htmlspecialchars($row['PhuongThuc'] ?? '', ENT_QUOTES);
        $ghichu     = htmlspecialchars($row['GhiChu'], ENT_QUOTES);
        $tongTien   = number_format($row['TongTien']);
        $ngayTao    = date('d/m/Y H:i:s', strtotime($row['NgayTao']));
        $status     = htmlspecialchars($row['TrangThai'] ?? 'Đang xử lý', ENT_QUOTES);
        $hinhThuc   = htmlspecialchars($row['HinhThuc'] ?? '', ENT_QUOTES);
        $note = htmlspecialchars($row['note'] ?? '', ENT_QUOTES);


       echo "<tr
    data-hotename=\"{$hoten}\"
    data-sdt=\"{$sdt}\"
    data-diachi=\"{$diachi}\"
    data-info=\"{$ghichu}\"
    data-phuongthuc=\"{$phuongThuc}\"
    data-tongtien=\"{$row['TongTien']}\"
    data-ngaytao=\"{$row['NgayTao']}\"
    data-status=\"{$status}\"
    data-hinhthuc=\"{$hinhThuc}\"
    data-note=\"{$note}\"
>
    <td>{$ma}</td>
    <td>{$hoten}</td>
    <td>{$sdt}</td>
    <td>{$diachi}</td>
    <td>{$phuongThuc}</td>
    <td>{$ghichu}</td>
    <td>{$hinhThuc}</td>
    <td>{$status}</td>
    <td>{$tongTien}</td>
    <td>{$ngayTao}</td>
    <td><button class='btn btn-view'>Xem</button></td>
</tr>";

    }
} else {
    echo "<tr><td colspan='11'>Chưa có đơn hàng nào</td></tr>";
}

$conn->close();
?>
