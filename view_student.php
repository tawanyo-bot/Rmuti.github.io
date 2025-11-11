<?php
session_name("ADMINSESSID");  // แยก session
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ตรวจสอบว่ามี id ส่งมาหรือไม่
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ไม่พบข้อมูลนักเรียน";
    exit;
}

$id = intval($_GET['id']);

// ดึงข้อมูลนักเรียนจากฐานข้อมูล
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
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background: #fffaf0;
    padding: 30px;
    color: #374151;
}

h2 {
    text-align: center;
    color: #d97706;
    margin-bottom: 25px;
}

table {
    border-collapse: collapse;
    width: 100%;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #f3f4f6;
}

th {
    background: #fbbf24;
    color: #fff;
    font-weight: 600;
    text-align: left;
}

tr:nth-child(even) {
    background: #fef7e6;
}

tr:hover {
    background: #fff3d6;
}

a.button {
    display: inline-block;
    padding: 10px 16px;
    margin: 5px 3px 0 0;
    border-radius: 8px;
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

a.button:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

a.button.edit { background: #f59e0b; }      /* แก้ไข */
a.button.delete { background: #ef4444; }    /* ลบ */
a.button.print { background: #3b82f6; }     /* พิมพ์เอกสาร */
a.button.back { background: #6b7280; }      /* กลับหน้าหลัก */
</style>
</head>
<body>

<h2>ข้อมูลนักเรียน: <?php echo htmlspecialchars($student['studentName']); ?></h2>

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
<tr><th>ไฟล์บัตรประชาชน</th>
<td>
<?php if($student['idcard_file']) echo '<a href="'.$student['idcard_file'].'" target="_blank">ดูไฟล์</a>'; ?>
</td></tr>

<tr><th>ไฟล์ทะเบียนบ้าน</th>
<td>
<?php if($student['house_file']) echo '<a href="'.$student['house_file'].'" target="_blank">ดูไฟล์</a>'; ?>
</td></tr>

<tr><th>วันที่สร้าง</th><td><?php echo $student['created_at']; ?></td></tr>
</table>

<br>
<a class="button edit" href="edit.php?id=<?php echo $student['id']; ?>">แก้ไข</a>
<a class="button delete" href="delete.php?id=<?php echo $student['id']; ?>" onclick="return confirm('คุณแน่ใจหรือว่าต้องการลบ?')">ลบ</a>
<a class="button print" href="print_form.php?id=<?php echo $student['id']; ?>" target="_blank">พิมพ์เอกสาร</a>
<a class="button back" href="admin.php">กลับหน้าหลัก</a>

</body>
</html>

