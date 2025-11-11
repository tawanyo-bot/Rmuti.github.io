<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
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
    echo "ไม่พบข้อมูลนักเรียน";
    exit;
}

$student = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fields = [
        'parentName','phone','address','studentName','idcard',
        'classYear','major','eduYear','parentId','relation','dob',
        'age','classGroup','uniformFee','supplyFee','email','bankAccount','bankName','note'
    ];

    $updates = [];
    foreach($fields as $f){
        $val = $conn->real_escape_string($_POST[$f] ?? '');
        $updates[] = "$f='$val'";
    }

    $updateSql = "UPDATE borrow_forms SET " . implode(",", $updates) . " WHERE id=$id";

    if($conn->query($updateSql)){
        header("Location: view_student.php?id=$id");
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
    body {
        font-family: "Prompt", sans-serif;
        background-color: #fffaf5;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 800px;
        margin: 50px auto;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(255, 138, 0, 0.2);
        padding: 40px 50px;
    }

    h2 {
        text-align: center;
        color: #ff7a00;
        margin-bottom: 25px;
    }

    form label {
        display: block;
        font-weight: 500;
        margin-top: 12px;
        color: #444;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1.5px solid #ffd1a1;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.2s;
    }

    input:focus, textarea:focus {
        border-color: #ff8800;
        box-shadow: 0 0 4px rgba(255, 136, 0, 0.3);
        outline: none;
    }

    textarea {
        min-height: 70px;
        resize: vertical;
    }

    button {
        background: linear-gradient(90deg, #ff8800, #ff6a00);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-size: 16px;
        margin-top: 25px;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
    }

    button:hover {
        background: linear-gradient(90deg, #ff9a2b, #ff7a00);
        transform: translateY(-1px);
    }

    .links {
        text-align: center;
        margin-top: 20px;
    }

    .links a {
        color: #ff7a00;
        text-decoration: none;
        margin: 0 8px;
        transition: 0.2s;
        font-weight: 500;
    }

    .links a:hover {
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

    <div class="links">
        <a href="view_student.php?id=<?php echo $student['id']; ?>">ยกเลิก</a> | 
        <a href="admin.php">กลับหน้าหลัก</a>
    </div>
</div>

</body>
</html>
