<?php
include_once 'connect.php';
$q = isset($_GET['q']) ? $conn->real_escape_string(trim($_GET['q'])) : '';
$sql = "SELECT ID_MonAn, TenMon, DonGia, Loai, TrangThai FROM monan WHERE TenMon LIKE '%".$q."%' OR Loai LIKE '%".$q."%'";
$res = $conn->query($sql);
$list = [];
if($res && $res->num_rows>0){
    while($r = $res->fetch_assoc()) $list[] = $r;
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['count'=>count($list),'results'=>$list], JSON_UNESCAPED_UNICODE);
?>
