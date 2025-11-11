<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แดชบอร์ดผู้ดูแลระบบ</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Prompt", sans-serif;
    background: linear-gradient(135deg, #fff8f0 0%, #ffffff 100%);
    margin: 0;
    padding: 0;
    color: #2c2c2c;
}

/* แถบ Navbar ด้านบน */
.navbar {
    background: linear-gradient(90deg, #fbbf24, #f59e0b);
    color: white;
    padding: 14px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}
.navbar .title {
    font-size: 20px;
    font-weight: 600;
    letter-spacing: 0.5px;
}
.navbar .logout {
    background: rgba(255,255,255,0.15);
    color: #fff;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.navbar .logout:hover {
    background: rgba(255,255,255,0.35);
    transform: translateY(-1px);
}

/* กล่องหลัก */
.container {
    max-width: 850px;
    margin: 80px auto;
    background: #fff;
    padding: 40px 45px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    text-align: center;
    border: 1px solid #fde68a;
}

h1 {
    color: #d97706;
    margin-bottom: 10px;
    font-size: 26px;
    font-weight: 600;
}
p {
    color: #4b5563;
    font-size: 15px;
    margin-bottom: 10px;
}

/* ปุ่มกลุ่ม */
.button-group {
    margin-top: 30px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}

a.button {
    display: inline-block;
    background: linear-gradient(135deg, #f59e0b, #f97316);
    color: white;
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-weight: 500;
    min-width: 180px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

a.button:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-3px);
}

/* ปุ่มสีเขียวพิเศษ */
a.button.add-user {
    background: linear-gradient(135deg, #10b981, #059669);
}
a.button.add-user:hover {
    background: linear-gradient(135deg, #059669, #047857);
}

/* ปิดท้าย */
.footer {
    text-align: center;
    margin-top: 50px;
    font-size: 13px;
    color: #9ca3af;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="title">🛠️ ระบบจัดการผู้ดูแล</div>
    <a href="logout.php" class="logout">ออกจากระบบ</a>
</div>

<div class="container">
    <h1>แดชบอร์ดผู้ดูแลระบบ</h1>
    <p>สวัสดี, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong></p>
    <p>สิทธิ์การใช้งาน: <b><?php echo htmlspecialchars($_SESSION['role']); ?></b></p>

    <div class="button-group">
        <a href="users.php" class="button">👥 จัดการผู้ใช้</a>
        <a href="admin.php" class="button">📄 จัดการฟอร์มยืม</a>
        <a href="add_user.php" class="button add-user">➕ เพิ่มผู้ใช้ใหม่</a>
    </div>

    <div class="footer">
        © 2025 ระบบจัดการยืมครุภัณฑ์ — Admin Panel
    </div>
</div>

</body>
</html>
