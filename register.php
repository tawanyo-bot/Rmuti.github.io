<?php
session_start();
include 'db.php';

// ถ้าเป็นการส่งข้อมูลจาก fetch
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    $student_id = $conn->real_escape_string($data['student_id']);
    $fullname = $conn->real_escape_string($data['fullname']);
    $phone = $conn->real_escape_string($data['phone']);
    $email = $conn->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT);

    // ตรวจสอบว่ามีอีเมลหรือรหัสนักศึกษานี้แล้วหรือยัง
    $check = $conn->query("SELECT * FROM users WHERE email='$email' OR student_id='$student_id'");
    if ($check->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "บัญชีนี้มีอยู่แล้ว"]);
        exit();
    }

    // เพิ่มข้อมูลใหม่ พร้อม role = user
    $sql = "INSERT INTO users (student_id, fullname, phone, email, password, created_at, role)
            VALUES ('$student_id', '$fullname', '$phone', '$email', '$password', NOW(), 'user')";

    if ($conn->query($sql)) {
        echo json_encode(["success" => true, "message" => "สมัครสมาชิกสำเร็จ!"]);
    } else {
        echo json_encode(["success" => false, "message" => "เกิดข้อผิดพลาด: " . $conn->error]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก | ฟอร์มเบิกเงิน RMUTI</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap');

body {
    margin: 0;
    font-family: "Prompt", sans-serif;
    background: #fff7ef; /* พื้นหลังครีมอ่อน */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* กล่องกลาง */
.card {
    background: #fff;
    padding: 50px 55px;
    border-radius: 20px;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
    width: 400px;
    text-align: center;
}

/* โลโก้ */
.logo {
    width: 80px;
    margin-bottom: 10px;
}

/* หัวเรื่อง */
h2 {
    color: #d97118;
    font-weight: 600;
    font-size: 22px;
    margin-bottom: 4px;
}

/* คำอธิบายใต้หัวข้อ */
.subtitle {
    font-size: 13px;
    color: #888;
    margin-bottom: 25px;
}

/* ป้ายกำกับ */
label {
    display: block;
    text-align: left;
    font-weight: 500;
    font-size: 15px;
    margin: 10px 0 6px;
    color: #333;
}

/* ช่องกรอก */
input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
    background: #fdfcfb;
    font-size: 15px;
    transition: 0.2s;
}

input:focus {
    border-color: #d97118;
    outline: none;
    background: #fffaf3;
    box-shadow: 0 0 6px rgba(217,113,24,0.25);
}

/* ปุ่ม */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #d97118;
    color: white;
    font-size: 16px;
    font-weight: 500;
    margin-top: 5px;
    cursor: pointer;
    transition: 0.25s;
}

button:hover {
    background: #c26110;
    transform: translateY(-2px);
}

/* ลิงก์เข้าสู่ระบบ */
.login-link {
    margin-top: 14px;
    text-align: center;
}

.login-link a {
    color: #d97118;
    text-decoration: none;
    font-weight: 500;
}

.login-link a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>
    <div class="card">
        <img src="https://upload.wikimedia.org/wikipedia/th/8/82/RMUTI_Logo.png" class="logo" alt="RMUTI Logo">
        <h2>ฟอร์มสมัครสมาชิก</h2>
        <div class="subtitle">สำหรับนักศึกษาเพื่อใช้งานระบบเบิกเงิน</div>

        <form id="registerForm">
            <label>รหัสนักศึกษา</label>
            <input type="text" id="student_id" required>

            <label>ชื่อ-นามสกุล</label>
            <input type="text" id="fullname" required>

            <label>เบอร์โทรศัพท์</label>
            <input type="text" id="phone" required>

            <label>อีเมล</label>
            <input type="email" id="email" required>

            <label>รหัสผ่าน</label>
            <input type="password" id="password" required>

            <button type="submit">สมัครสมาชิก</button>
        </form>

        <div class="login-link">
            <a href="login.php">เข้าสู่ระบบ</a>
        </div>
    </div>

    <script>
    document.getElementById("registerForm").addEventListener("submit", async (e) => {
        e.preventDefault();

        const student_id = document.getElementById("student_id").value.trim();
        const fullname = document.getElementById("fullname").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();

        try {
            const res = await fetch("register.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ student_id, fullname, phone, email, password }),
            });

            const data = await res.json();
            alert(data.message);
            if (data.success) {
                window.location.href = "login.php";
            }
        } catch (err) {
            alert("เกิดข้อผิดพลาดในการเชื่อมต่อ");
            console.error(err);
        }
    });
    </script>
</body>
</html>
