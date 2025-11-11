<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $fullname   = $conn->real_escape_string($_POST['fullname']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    $role       = $conn->real_escape_string($_POST['role']);

    $check_sql = "SELECT * FROM users WHERE email='$email' OR student_id='$student_id'";
    $check = $conn->query($check_sql);
    if ($check->num_rows > 0) {
        echo "<script>alert('มีผู้ใช้นี้แล้ว');</script>";
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (student_id, fullname, phone, email, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $student_id, $fullname, $phone, $email, $password, $role);
        if($stmt->execute()){
            echo "<script>alert('เพิ่มผู้ใช้สำเร็จ'); window.location='users.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด: ".$conn->error."');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มผู้ใช้ใหม่</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Prompt", sans-serif;
    background: linear-gradient(135deg, #fff8f0 0%, #ffffff 100%);
    margin: 0;
    padding: 0;
    color: #2c2c2c;
}
.container {
    max-width: 480px;
    margin: 70px auto;
    background: #fff;
    padding: 35px 40px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    border: 1px solid #fde68a;
}
h2 {
    text-align: center;
    color: #d97706;
    font-weight: 600;
    font-size: 24px;
    margin-bottom: 25px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
label {
    display: block;
    margin-top: 14px;
    font-weight: 500;
    color: #374151;
    font-size: 15px;
}
input, select {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: 1px solid #fbbf24;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
    box-sizing: border-box;
}
input:focus, select:focus {
    outline: none;
    border-color: #f59e0b;
    box-shadow: 0 0 6px rgba(245, 158, 11, 0.3);
}
button.submit {
    width: 100%;
    padding: 12px;
    margin-top: 25px;
    background: linear-gradient(135deg, #f97316, #ea580c);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
button.submit:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-2px);
}
a.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
    color: #fff;
    background: #9ca3af;
    padding: 10px;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
a.back:hover {
    background: #6b7280;
    transform: translateY(-2px);
}
</style>
</head>
<body>
<div class="container">
    <h2>เพิ่มผู้ใช้ใหม่</h2>
    <form method="POST">
        <label>รหัสนักเรียน</label>
        <input type="text" name="student_id" placeholder="เช่น 63010001" required>

        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" placeholder="เช่น นายสมชาย ใจดี" required>

        <label>เบอร์โทร</label>
        <input type="tel" name="phone" placeholder="0812345678" required>

        <label>อีเมล</label>
        <input type="email" name="email" placeholder="example@email.com" required>

        <label>รหัสผ่าน</label>
        <input type="password" name="password" placeholder="รหัสผ่านสำหรับเข้าสู่ระบบ" required>

        <label>สิทธิ์</label>
        <select name="role">
            <option value="user" selected>user</option>
            <option value="admin">admin</option>
        </select>

        <button type="submit" class="submit">เพิ่มผู้ใช้</button>
    </form>
    <a href="dashboard_admin.php" class="back">⬅ กลับไปแดชบอร์ด</a>
</div>
</body>
</html>
