<?php
session_name("USERSESSID");
session_start();
include 'db.php';

// ตรวจสอบล็อกอิน
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// ดึง student_id ของผู้ใช้ปัจจุบัน
$student_id = $_SESSION['student_id'];

// ดึงข้อมูลฟอร์มของผู้ใช้
$sql = "SELECT * FROM borrow_forms WHERE user_id = (
            SELECT id FROM users WHERE student_id='$student_id'
        ) ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ประวัติการเบิกเงิน</title>
<style>
body {
    font-family: "TH Sarabun New", sans-serif;
    background:#f4f9ff;
    margin:0; padding:20px; color:#1a1a1a;
}
h2 {
    color:#edaf51;
    margin-bottom:20px;
}
/* Table styling */
.table-container { overflow-x:auto; }
table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    border-radius:8px;
    overflow:hidden;
}
th, td {
    padding:12px 15px;
    text-align:left;
}
th {
    background:#edaf51;
    color:#fff;
    font-weight:600;
}
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#ffeabf; }

/* Buttons */
a.button {
    padding:6px 12px;
    background:#007bff;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-weight:600;
    transition:0.2s;
}
a.button:hover { background:#0056b3; }

a.button-delete {
    background:#ef4444;
}
a.button-delete:hover {
    background:#dc2626;
}

/* Responsive */
@media (max-width:768px) {
    th, td { padding:10px 8px; font-size:14px; }
    a.button { padding:4px 8px; font-size:13px; }
}
</style>
</head>
<body>

<h2>ประวัติการเบิกเงินของ <?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>

<?php if($result && $result->num_rows > 0): ?>
<div class="table-container">
<table>
<tr>
    <th>ID</th>
    <th>วันที่สร้าง</th>
    <th>นักเรียน</th>
    <th>ผู้ปกครอง</th>
    <th>สถานะ</th>
    <th>จัดการ</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><?php echo htmlspecialchars($row['studentName']); ?></td>
    <td><?php echo htmlspecialchars($row['parentName']); ?></td>
    <td><?php echo isset($row['consent']) && $row['consent'] ? 'อนุมัติ' : 'รอการตรวจ'; ?></td>
    <td>
        <a class="button" href="view_student2.php?id=<?php echo $row['id']; ?>">ดูรายละเอียด</a>
        <a class="button button-delete" href="delete_form.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('คุณแน่ใจหรือว่าต้องการลบข้อมูลนี้?')">ลบ</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
<?php else: ?>
<p style="background:#fff; padding:15px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.05);">
    ยังไม่มีข้อมูลประวัติการเบิกเงิน
</p>
<?php endif; ?>

</body>
</html>
