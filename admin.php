<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ดึงข้อมูลฟอร์ม
$searchName = '';
$where = '';
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $searchName = $conn->real_escape_string($_GET['search']);
    $where = "WHERE studentName LIKE '%$searchName%'";
}

$sql = "SELECT * FROM borrow_forms $where ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin - จัดการฟอร์มยืม</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Prompt", sans-serif;
    background: linear-gradient(135deg, #fff8f0 0%, #ffffff 100%);
    padding: 40px;
    color: #2c2c2c;
    margin: 0;
}
.container {
    max-width: 1100px;
    margin: 0 auto;
}
h2 {
    color: #d97706;
    font-weight: 600;
    font-size: 24px;
    margin-bottom: 20px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
form.search-form {
    background: #fff;
    padding: 16px 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}
label { font-weight: 500; color: #444; }
input[type=text] {
    padding: 8px 10px;
    border: 1px solid #fbbf24;
    border-radius: 6px;
    width: 250px;
    font-size: 14px;
}
input[type=submit], .button {
    padding: 8px 14px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #f97316, #ea580c);
    color: white;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.25s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    text-decoration: none;
}
input[type=submit]:hover, .button:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-2px);
}
.button-gray {
    background: #9ca3af;
}
.button-gray:hover {
    background: #6b7280;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    border: 1px solid #fde68a;
}
th, td {
    padding: 12px 10px;
    text-align: left;
    font-size: 15px;
}
th {
    background: linear-gradient(135deg, #f59e0b, #ea580c);
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.3px;
}
tr:nth-child(even) { background-color: #fffaf0; }
tr:hover {
    background-color: #fff3e0;
    transition: 0.3s ease;
}
a.button {
    padding: 6px 10px;
    font-size: 13px;
}
a.button-delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}
a.button-delete:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-2px);
}
td.center {
    text-align: center;
    color: #9ca3af;
}
</style>
</head>
<body>

<div class="container">
    <h2>Admin - จัดการฟอร์มยืม</h2>

    <form class="search-form" method="get">
        <label>ค้นหานักเรียนตามชื่อ:</label>
        <input type="text" name="search" value="<?php echo htmlspecialchars($searchName); ?>" placeholder="กรอกชื่อนักเรียน...">
        <input type="submit" value="ค้นหา">
        <a class="button button-gray" href="admin.php">แสดงทั้งหมด</a>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>ผู้ปกครอง</th>
            <th>นักเรียน</th>
            <th>วันที่สร้าง</th>
            <th>จัดการ</th>
        </tr>

        <?php if($result && $result->num_rows>0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['parentName']); ?></td>
                <td><?php echo htmlspecialchars($row['studentName']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a class="button" href="view_student.php?id=<?php echo $row['id']; ?>">จัดการ</a>
                    <a class="button button-delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('คุณแน่ใจหรือว่าต้องการลบ?')">ลบ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
        <tr>
            <td colspan="5" class="center">ไม่พบข้อมูล</td>
        </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
