<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายชื่อผู้ใช้</title>
<style>
body {
    font-family: "Prompt", "Segoe UI", sans-serif;
    background: linear-gradient(135deg, #fff7ed 0%, #fff 100%);
    padding: 40px;
    color: #2c2c2c;
    margin: 0;
}
h2 {
    font-weight: 600;
    font-size: 24px;
    margin-bottom: 25px;
    color: #d97706;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
.container {
    max-width: 1100px;
    margin: 0 auto;
}
a.logout {
    float: right;
    padding: 8px 14px;
    background: linear-gradient(135deg, #f97316, #ea580c);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transition: all 0.25s ease;
}
a.logout:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-2px);
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border: 1px solid #fde68a;
}
th, td {
    padding: 14px 12px;
    text-align: left;
    font-size: 15px;
}
th {
    background: linear-gradient(135deg, #f59e0b, #ea580c);
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.3px;
    font-size: 14.5px;
}
tr:nth-child(even) { background-color: #fffaf0; }
tr:hover {
    background-color: #fff3e0;
    transition: 0.3s ease;
}
a.button, button.button {
    display:inline-block;
    padding:6px 12px;
    background: linear-gradient(135deg, #f97316, #ea580c);
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    font-size:13.5px;
    border:none;
    cursor:pointer;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    transition: all 0.25s ease;
}
a.button:hover, button.button:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-2px);
}
button.delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}
button.delete:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
}
.center {
    text-align: center;
    color: #9ca3af;
    font-size: 14px;
}
</style>
</head>
<body>

<div class="container">
    <h2>รายชื่อผู้ใช้ทั้งหมด 
        <a href="logout.php" class="logout">ออกจากระบบ</a>
    </h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>รหัสนักเรียน</th>
                <th>ชื่อ-นามสกุล</th>
                <th>เบอร์โทร</th>
                <th>อีเมล</th>
                <th>วันที่สมัคร</th>
                <th>สิทธิ์</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="button">แก้ไข</a>
                            <form action="delete_user.php" method="POST" style="display:inline;" onsubmit="return confirm('แน่ใจหรือว่าต้องการลบผู้ใช้นี้?')">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="button delete">ลบ</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="center">ไม่มีข้อมูลผู้ใช้</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
