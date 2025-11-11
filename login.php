<?php
include 'db.php';

// เช็คว่าเป็น POST request หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    $emailOrStudentId = $conn->real_escape_string($data['email']);
    $password = $data['password'];

    // ตรวจสอบผู้ใช้
    $sql = "SELECT * FROM users WHERE email='$emailOrStudentId' OR student_id='$emailOrStudentId'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {

            // แยก session ตาม role **ก่อนเริ่ม session**
            if ($user['role'] === 'admin') {
                session_name("ADMINSESSID");
            } else {
                session_name("USERSESSID");
            }
            session_start(); // เริ่ม session หลังตั้งชื่อ

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                "success" => true,
                "message" => "เข้าสู่ระบบสำเร็จ",
                "user" => [
                    "id" => $user['id'],
                    "student_id" => $user['student_id'],
                    "fullname" => $user['fullname'],
                    "role" => $_SESSION['role']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "รหัสผ่านไม่ถูกต้อง"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "ไม่พบผู้ใช้"]);
    }

    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg, #fff7ed, #fff2e8);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.card {
    background:#fff;
    padding:50px 40px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    width:400px;
    text-align:center;
    animation:slideUp 0.8s ease-out forwards;
}
@keyframes slideUp {
    from { transform: translateY(40px); opacity:0; }
    to { transform: translateY(0); opacity:1; }
}
.header {
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:25px;
}
.header img {
    height:60px;
    margin-right:12px;
}
.header h2 {
    margin:0;
    color:#d97706;
}
.header p {
    margin:2px 0 0;
    font-size:13px;
    color:#555;
}
label {
    display:block;
    margin:10px 0 5px;
    font-weight:500;
    text-align:left;
}
input {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    background:#fefbf7;
    transition: all 0.3s ease;
}
input:focus {
    outline:none;
    border-color:#d97706;
    box-shadow:0 0 6px rgba(217,119,6,0.4);
}
button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    background:#d97706;
    color:#fff;
    transition: all 0.3s ease;
}
button:hover {
    background:#f59e0b;
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(217,119,6,0.3);
}
.register-link {
    margin-top:15px;
    text-align:center;
}
.register-link a {
    color:#d97706;
    text-decoration:none;
    font-weight:500;
}
.register-link a:hover {
    color:#f59e0b;
    text-decoration:underline;
}
</style>
</head>
<body>
<div class="card">
    <div class="header">
        <img src="https://www.surin.rmuti.ac.th/th/ShowePic/RMUTI2.png" alt="โลโก้ RMUTI">
        <div>
            <h2>ฟอร์มเบิกเงิน</h2>
            <p>เข้าสู่ระบบเพื่อกรอกและพิมพ์เอกสาร</p>
        </div>
    </div>

    <form id="loginForm">
        <label>อีเมล / รหัสนักศึกษา</label>
        <input type="text" id="username" required>
        <label>รหัสผ่าน</label>
        <input type="password" id="password" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <div class="register-link">
        <p><a href="register.php">สมัครสมาชิก</a></p>
    </div>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", async(e) => {
    e.preventDefault();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    try {
        const res = await fetch("login.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email: username, password: password }),
            credentials: "include"
        });
        const data = await res.json();

        if (data.success) {
            if (data.user.role.trim() === "admin") {
                alert("เข้าสู่ระบบสำเร็จ! กำลังไปยังหน้าแอดมิน...");
                window.location.href = "dashboard_admin.php";
            } else {
                alert("เข้าสู่ระบบสำเร็จ! กำลังไปยังหน้าหลัก...");
                window.location.href = "index.php";
            }
        } else {
            alert(data.message || "เข้าสู่ระบบไม่สำเร็จ");
        }
    } catch (error) {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้");
    }
});
</script>
</body>
</html>
