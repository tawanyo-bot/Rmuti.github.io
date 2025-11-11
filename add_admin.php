<?php
session_start();
include 'db.php';

// เช็คว่าผู้ใช้เป็น admin จริง ๆ หรือไม่
//if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
//    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
//    exit;
//}

// ประมวลผลฟอร์มเมื่อ submit
$message = '';
if(isset($_POST['submit'])){
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $fullname   = $conn->real_escape_string($_POST['fullname']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสรหัสผ่าน

    // กำหนด role เป็น admin
    $role = 'admin';

    $sql = "INSERT INTO users (student_id, fullname, phone, email, password, role)
            VALUES ('$student_id','$fullname','$phone','$email','$password','$role')";

    if($conn->query($sql)){
        $message = "เพิ่มผู้ใช้ admin สำเร็จ!";
    } else {
        $message = "เกิดข้อผิดพลาด: ".$conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มผู้ใช้ Admin</title>
<style>
body { font-family:sans-serif; background:#f0f0f0; padding:30px; }
form { background:#fff; padding:20px; border-radius:8px; max-width:400px; margin:auto; }
label{display:block; margin-top:10px;}
input[type=text], input[type=email], input[type=password] { width:100%; padding:8px; margin-top:5px; }
button { margin-top:15px; padding:10px 15px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer;}
button:hover{background:#0056b3;}
.message { margin-bottom:15px; color:green; }
</style>
</head>
<body>

<h2 style="text-align:center;">เพิ่มผู้ใช้ Admin</h2>

<?php if($message): ?>
<p class="message"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post">
    <label>รหัสนักศึกษา</label>
    <input type="text" name="student_id" required>

    <label>ชื่อ-นามสกุล</label>
    <input type="text" name="fullname" required>

    <label>เบอร์โทรศัพท์</label>
    <input type="text" name="phone" required>

    <label>อีเมล</label>
    <input type="email" name="email" required>

    <label>รหัสผ่าน</label>
    <input type="password" name="password" required>

    <button type="submit" name="submit">เพิ่มผู้ใช้ Admin</button>
</form>

</body>
</html>
