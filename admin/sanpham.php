<?php
header('Content-Type: application/json; charset=utf-8');
$conn = new mysqli('localhost','root','','foodfast');
if($conn->connect_error){ 
    echo json_encode(['success'=>false,'message'=>'Kết nối thất bại']); 
    exit; 
}

// Lấy sản phẩm, thêm cột SoLuong
$sql = "SELECT sp.MaSP, sp.TenSP, sp.Gia, sp.Anh, sp.SoLuong, dm.TenDM 
        FROM SanPham sp
        LEFT JOIN DanhMuc dm ON sp.MaDM = dm.MaDM";
$result = $conn->query($sql);
$products = [];
if($result){
    while($row=$result->fetch_assoc()){
        $products[]=[
            'id'=>$row['MaSP'],
            'name'=>$row['TenSP'],
            'price'=>(int)$row['Gia'],
            'quantity'=>(int)$row['SoLuong'],   // thêm trường số lượng
            'category'=>$row['TenDM'] ?? 'Chưa phân loại',
            'image'=>$row['Anh'] ? 'img/products/'.$row['Anh'] : null
        ];
    }
}

// Lấy danh mục
$sql_dm = "SELECT MaDM, TenDM FROM DanhMuc";
$result_dm = $conn->query($sql_dm);
$categories=[];
if($result_dm){
    while($row=$result_dm->fetch_assoc()){
        $categories[]=['id'=>$row['MaDM'],'name'=>$row['TenDM']];
    }
}

echo json_encode(['success'=>true,'products'=>$products,'categories'=>$categories]);
$conn->close();

?>
