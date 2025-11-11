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
$sql = "SELECT * FROM borrow_forms WHERE id=$id AND user_id=".$_SESSION['user_id'];
$result = $conn->query($sql);

if($result->num_rows === 0){
    echo "คุณไม่มีสิทธิ์แก้ไขฟอร์มนี้หรือไม่พบข้อมูล";
    exit;
}

$student = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fields = [
        'parentName','phone','address','studentName','idcard','classYear','major','eduYear',
        'parentId','relation','dob','age','classGroup','uniformFee','supplyFee',
        'email','bankAccount','bankName','note'
    ];

    $updateParts = [];
    foreach($fields as $f){
        $val = $conn->real_escape_string($_POST[$f]);
        $updateParts[] = "$f='$val'";
    }

    $updateSql = "UPDATE borrow_forms SET " . implode(",", $updateParts) . " WHERE id=$id AND user_id=".$_SESSION['user_id'];

    if($conn->query($updateSql)){
        echo "<p style='font-family:sans-serif;'>✅ บันทึกข้อมูลเรียบร้อยแล้ว <a href='view_student2.php?id=$id'>กลับไปดูข้อมูล</a></p>";
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลนักเรียน</title>
<style>
:root {
  --orange: #f4a261;
  --orange-dark: #e76f51;
  --blue-bg: #f5faff;
  --white: #ffffff;
  --gray: #444;
  --radius: 12px;
}

body {
  font-family: "Prompt", sans-serif;
  background-color: var(--blue-bg);
  margin: 0;
  padding: 0;
  color: var(--gray);
}

.container {
  max-width: 850px;
  background: var(--white);
  margin: 40px auto;
  padding: 35px 45px;
  border-radius: var(--radius);
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
  text-align: center;
  color: var(--orange-dark);
  font-weight: 600;
  margin-bottom: 25px;
}

form label {
  font-weight: 600;
  display: block;
  margin-top: 15px;
  color: #333;
}

input, textarea {
  width: 100%;
  padding: 10px 12px;
  margin-top: 6px;
  border: 1px solid #ddd;
  border-radius: var(--radius);
  font-size: 15px;
  transition: border 0.2s, box-shadow 0.2s;
}

input:focus, textarea:focus {
  border-color: var(--orange);
  box-shadow: 0 0 6px rgba(244,162,97,0.4);
  outline: none;
}

button {
  background: var(--orange-dark);
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: var(--radius);
  margin-top: 25px;
  cursor: pointer;
  font-size: 16px;
  transition: background 0.3s, transform 0.1s;
}

button:hover {
  background: #d65b35;
  transform: scale(1.03);
}

.footer-links {
  text-align: center;
  margin-top: 25px;
  font-size: 15px;
}

.footer-links a {
  color: var(--orange-dark);
  text-decoration: none;
  margin: 0 10px;
  font-weight: 500;
}

.footer-links a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>
  <div class="container">
    <h2>แก้ไขข้อมูลนักเรียน: <?php echo htmlspecialchars($student['studentName']); ?></h2>

    <form method="post">
      <label>ผู้ปกครอง</label>
      <input type="text" name="parentName" value="<?php echo htmlspecialchars($student['parentName']); ?>">

      <label>โทรศัพท์</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>">

      <label>ที่อยู่</label>
      <textarea name="address"><?php echo htmlspecialchars($student['address']); ?></textarea>

      <label>ชื่อนักเรียน</label>
      <input type="text" name="studentName" value="<?php echo htmlspecialchars($student['studentName']); ?>">

      <label>รหัสบัตรประชาชน</label>
      <input type="text" name="idcard" value="<?php echo htmlspecialchars($student['idcard']); ?>">

      <label>ชั้นปี</label>
      <input type="text" name="classYear" value="<?php echo htmlspecialchars($student['classYear']); ?>">

      <label>สาขา</label>
      <input type="text" name="major" value="<?php echo htmlspecialchars($student['major']); ?>">

      <label>ปีการศึกษา</label>
      <input type="text" name="eduYear" value="<?php echo htmlspecialchars($student['eduYear']); ?>">

      <label>รหัสผู้ปกครอง</label>
      <input type="text" name="parentId" value="<?php echo htmlspecialchars($student['parentId']); ?>">

      <label>ความสัมพันธ์</label>
      <input type="text" name="relation" value="<?php echo htmlspecialchars($student['relation']); ?>">

      <label>วันเกิด</label>
      <input type="date" name="dob" value="<?php echo htmlspecialchars($student['dob']); ?>">

      <label>อายุ</label>
      <input type="number" name="age" value="<?php echo htmlspecialchars($student['age']); ?>">

      <label>ห้องเรียน</label>
      <input type="text" name="classGroup" value="<?php echo htmlspecialchars($student['classGroup']); ?>">

      <label>ค่าชุดนักเรียน</label>
      <input type="number" step="0.01" name="uniformFee" value="<?php echo htmlspecialchars($student['uniformFee']); ?>">

      <label>ค่าวัสดุ</label>
      <input type="number" step="0.01" name="supplyFee" value="<?php echo htmlspecialchars($student['supplyFee']); ?>">

      <label>อีเมล</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>">

      <label>บัญชีธนาคาร</label>
      <input type="text" name="bankAccount" value="<?php echo htmlspecialchars($student['bankAccount']); ?>">

      <label>ชื่อธนาคาร</label>
      <input type="text" name="bankName" value="<?php echo htmlspecialchars($student['bankName']); ?>">

      <label>หมายเหตุ</label>
      <textarea name="note"><?php echo htmlspecialchars($student['note']); ?></textarea>

      <button type="submit">💾 บันทึกการแก้ไข</button>
    </form>

    <div class="footer-links">
      <a href="view_student2.php?id=<?php echo $student['id']; ?>">ยกเลิก</a> |
      <a href="index.php">กลับหน้าหลัก</a>
    </div>
  </div>
</body>
</html>
