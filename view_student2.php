<?php
session_name("USERSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ไม่พบข้อมูลนักเรียน";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM borrow_forms WHERE id=$id LIMIT 1";
$result = $conn->query($sql);

if($result->num_rows === 0){
    echo "ไม่พบข้อมูลนักเรียนนี้";
    exit;
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ข้อมูลนักเรียน</title>
<link href="https://fonts.googleapis.com/css2?family=TH+Sarabun+New:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --orange: #ffb300;
    --orange-dark: #ff8c00;
    --red: #e74c3c;
    --blue: #3498db;
    --gray: #6c757d;
    --white: #ffffff;
    --bg-light: #fff8f0;
}

body {
    font-family: 'TH Sarabun New', sans-serif;
    background: #fff5f0;
    margin: 0;
    padding: 20px;
    color: #333;
}

h2 {
    text-align: center;
    color: var(--orange-dark);
    margin-bottom: 25px;
}

.table-container {
    max-width: 1000px;
    margin: 0 auto;
    background: var(--white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: var(--orange);
    color: var(--white);
    padding: 14px 12px;
    text-align: left;
    font-weight: 600;
}

td {
    background: var(--bg-light);
    padding: 14px 12px;
    color: #333;
}

tr td:first-child {
    font-weight: 600;
}

a.file-link {
    color: #3498db;
    text-decoration: underline;
}

.button-container {
    text-align: center;
    margin-top: 20px;
}

a.button {
    display: inline-block;
    padding: 10px 18px;
    margin: 5px 3px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    color: #fff;
    transition: 0.3s;
}

a.orange { background: var(--orange-dark); }
a.orange:hover { background: #e68a00; }

a.red { background: var(--red); }
a.red:hover { background: #c0392b; }

a.blue { background: var(--blue); }
a.blue:hover { background: #2980b9; }

a.gray { background: var(--gray); }
a.gray:hover { background: #5a6268; }

@media (max-width:768px){
    th, td { padding:12px 8px; font-size:15px; }
    a.button { padding:8px 14px; font-size:14px; }
}
</style>
</head>
<body>

<h2>ข้อมูลนักเรียน: <?php echo htmlspecialchars($student['studentName']); ?></h2>

<div class="table-container">
<table>
<tr><th>ผู้ปกครอง</th><td><?php echo htmlspecialchars($student['parentName']); ?></td></tr>
<tr><th>โทรศัพท์</th><td><?php echo htmlspecialchars($student['phone']); ?></td></tr>
<tr><th>ที่อยู่</th><td><?php echo htmlspecialchars($student['address']); ?></td></tr>
<tr><th>รหัสบัตรประชาชน</th><td><?php echo htmlspecialchars($student['idcard']); ?></td></tr>
<tr><th>ชั้นปี</th><td><?php echo htmlspecialchars($student['classYear']); ?></td></tr>
<tr><th>สาขา</th><td><?php echo htmlspecialchars($student['major']); ?></td></tr>
<tr><th>ปีการศึกษา</th><td><?php echo htmlspecialchars($student['eduYear']); ?></td></tr>
<tr><th>รหัสผู้ปกครอง</th><td><?php echo htmlspecialchars($student['parentId']); ?></td></tr>
<tr><th>ความสัมพันธ์</th><td><?php echo htmlspecialchars($student['relation']); ?></td></tr>
<tr><th>วันเกิด</th><td><?php echo htmlspecialchars($student['dob']); ?></td></tr>
<tr><th>อายุ</th><td><?php echo htmlspecialchars($student['age']); ?></td></tr>
<tr><th>ห้องเรียน</th><td><?php echo htmlspecialchars($student['classGroup']); ?></td></tr>
<tr><th>ค่าชุดนักเรียน</th><td><?php echo htmlspecialchars($student['uniformFee']); ?></td></tr>
<tr><th>ค่าวัสดุ</th><td><?php echo htmlspecialchars($student['supplyFee']); ?></td></tr>
<tr><th>อีเมล</th><td><?php echo htmlspecialchars($student['email']); ?></td></tr>
<tr><th>บัญชีธนาคาร</th><td><?php echo htmlspecialchars($student['bankAccount']); ?></td></tr>
<tr><th>ชื่อธนาคาร</th><td><?php echo htmlspecialchars($student['bankName']); ?></td></tr>
<tr><th>หมายเหตุ</th><td><?php echo htmlspecialchars($student['note']); ?></td></tr>
<tr><th>ไฟล์บัตรประชาชน</th><td><?php if($student['idcard_file']) echo '<a class="file-link" href="'.$student['idcard_file'].'" target="_blank">ดูไฟล์</a>'; ?></td></tr>
<tr><th>ไฟล์ทะเบียนบ้าน</th><td><?php if($student['house_file']) echo '<a class="file-link" href="'.$student['house_file'].'" target="_blank">ดูไฟล์</a>'; ?></td></tr>
<tr><th>วันที่สร้าง</th><td><?php echo $student['created_at']; ?></td></tr>
</table>
</div>

<div class="button-container">
<a class="button orange" href="edit2.php?id=<?php echo $student['id']; ?>">แก้ไข</a>
<a class="button red" href="delete_form.php?id=<?php echo $student['id']; ?>" onclick="return confirm('คุณแน่ใจหรือว่าต้องการลบ?')">ลบ</a>
<a class="button blue" href="print_form.php?id=<?php echo $student['id']; ?>" target="_blank">พิมพ์เอกสาร</a>
<a class="button gray" href="history.php">กลับหน้าหลัก</a>
</div>

</body>
</html>
