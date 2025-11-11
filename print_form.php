<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "borrow_system";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$data = [
    'parentName'=>'','phone'=>'','address'=>'','studentName'=>'','idcard'=>'',
    'classYear'=>'','major'=>'','eduYear'=>'','parentId'=>'','relation'=>'',
    'dob'=>'','age'=>'','classGroup'=>'','uniformFee'=>'','supplyFee'=>'',
    'email'=>'','bankAccount'=>'','bankName'=>'','created_at'=>''
];

if ($id > 0){
    $sql = "SELECT * FROM borrow_forms WHERE id=$id LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows>0){
        $data = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>เอกสารรับเงิน</title>
<style>
@page { size: A4; margin: 20mm 15mm 20mm 15mm; }
body {
    font-family: "TH Sarabun New", Tahoma, sans-serif;
    font-size: 18px;
    line-height: 1.5;
    background: #fff;
    color: #000;
    margin: 0;
}
.container {
    width: 90%;
    margin: auto;
}
.center { text-align: center; }
.right { text-align: right; }
h2 { margin: 0; font-size: 22px; }
.section { margin-bottom: 25px; }
hr { border: none; border-top: 1px solid #000; margin: 15px 0; }
table.fee { width:100%; border-collapse:collapse; margin-top:10px; }
table.fee td, table.fee th { border:1px solid #000; padding:6px; }
table.fee th { text-align:center; }
.total { text-align:right; font-weight:bold; margin-top:8px; }
.sign { margin-top:30px; line-height:2.4; }
button { 
    padding:8px 20px; 
    background:#007bff; 
    color:#fff; 
    border:none; 
    border-radius:5px; 
    font-size:16px; 
    cursor:pointer;
}
button:hover { background:#0056b3; }
@media print { button { display:none; } }
</style>
</head>
<body>

<div class="container">

<div class="center">
    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c6/Logo_rmuti.png" width="90"><br>
    <h2>ใบสำคัญรับเงิน</h2>
    <p>ภาคเรียนที่ 1 ปีการศึกษา 2568</p>
    <p>มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน วิทยาเขตขอนแก่น<br>จังหวัดขอนแก่น</p>
</div>

<p class="right">เอกสารหมายเลข 1</p>
<p>วันที่: <?php echo date('d / m / Y', strtotime($data['created_at'] ?? date('Y-m-d'))); ?></p>

<div class="section">
(ชื่อผู้ปกครอง) ข้าพเจ้า นาย/นาง/นางสาว <?php echo htmlspecialchars($data['parentName']); ?><br>
ที่อยู่: <?php echo htmlspecialchars($data['address']); ?><br><br>

(นักเรียนชื่อ) ผู้ปกครองของ นาย/นาง/นางสาว <?php echo htmlspecialchars($data['studentName']); ?><br>
หมายเลขบัตรประชาชน <?php echo htmlspecialchars($data['idcard']); ?><br>
ระดับชั้น <?php echo htmlspecialchars($data['classYear']); ?> 
สาขา <?php echo htmlspecialchars($data['major']); ?> 
ห้อง/กลุ่มเรียน <?php echo htmlspecialchars($data['classGroup']); ?><br>
วันเกิด <?php echo htmlspecialchars($data['dob']); ?> อายุ <?php echo htmlspecialchars($data['age']); ?> ปี<br>
ความสัมพันธ์กับนักเรียน: <?php echo htmlspecialchars($data['relation']); ?>
</div>

<table class="fee">
<tr>
    <th>รายการ</th>
    <th>จำนวน</th>
    <th>จำนวนเงิน (บาท)</th>
</tr>
<tr>
    <td>ค่าเครื่องแบบนักเรียน</td>
    <td>1</td>
    <td><?php echo number_format($data['uniformFee'],2); ?></td>
</tr>
<tr>
    <td>ค่าอุปกรณ์การเรียน</td>
    <td>1</td>
    <td><?php echo number_format($data['supplyFee'],2); ?></td>
</tr>
</table>

<p class="total">
รวมทั้งสิ้น <?php echo number_format(($data['uniformFee']+$data['supplyFee']),2); ?> บาท
</p>

<div class="sign">
ลงชื่อ ....................................................<br>
(....................................................)<br>
ผู้รับเงิน (ผู้ปกครอง/นักศึกษา)<br><br>
ลงชื่อ ....................................................<br>
(....................................................)<br>
ผู้จ่ายเงิน/เจ้าหน้าที่การเงิน
</div>

<hr>

<div class="center">
<h2>แบบแสดงความยินยอมการรับเงินผ่านระบบ KTB Corporate Online</h2>
</div>
<p>วันที่ <?php echo date('d / m / Y', strtotime($data['created_at'] ?? date('Y-m-d'))); ?></p>
<p>
ข้าพเจ้า นาย/นาง/นางสาว <?php echo htmlspecialchars($data['parentName']); ?> อายุ <?php echo htmlspecialchars($data['age']); ?> ปี<br>
เลขประจำตัวประชาชน <?php echo htmlspecialchars($data['idcard']); ?><br>
ขอแสดงความยินยอมให้นำเงินโอนผ่านระบบ KTB Corporate Online เข้าบัญชีธนาคารของข้าพเจ้าที่แจ้งไว้<br><br>
Email: <?php echo htmlspecialchars($data['email']); ?><br><br>
ข้าพเจ้าขอรับรองว่าข้อมูลดังกล่าวเป็นความจริง และขอรับผิดชอบหากเกิดข้อผิดพลาดจากการให้ข้อมูลไม่ถูกต้อง<br>
พร้อมทั้งขอรับรองว่าข้าพเจ้าไม่เคยได้รับเงินจากระบบ KTB Corporate Online มาก่อนหน้านี้
</p>

<div class="sign">
ลงชื่อ ....................................................<br>
(....................................................)<br>
ผู้มีสิทธิ์รับเงิน
</div>

<div class="center" style="margin-top:25px;">
    <button onclick="window.print()">พิมพ์เอกสาร</button>
</div>

</div>
</body>
</html>
