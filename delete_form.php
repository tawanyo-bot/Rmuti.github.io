<?php
// ✅ สำหรับ USER เท่านั้น
session_name("USERSESSID");
session_start();
include 'db.php';

// ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "ไม่พบ ID ที่ต้องการลบ";
    exit;
}

// ตรวจสอบว่าฟอร์มนี้เป็นของผู้ใช้คนนี้จริงไหม
$stmt = $conn->prepare("SELECT idcard_file, house_file, transfer_slip FROM borrow_forms WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // ✅ ลบไฟล์แนบ
    foreach (['idcard_file', 'house_file', 'transfer_slip'] as $fileField) {
        if (!empty($row[$fileField]) && file_exists($row[$fileField])) {
            unlink($row[$fileField]);
        }
    }

    // ✅ ลบข้อมูลในฐานข้อมูล
    $delete = $conn->prepare("DELETE FROM borrow_forms WHERE id = ? AND user_id = ?");
    $delete->bind_param("ii", $id, $user_id);
    $delete->execute();

    if ($delete->affected_rows > 0) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว'); window.location.href='history.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
} else {
    echo "ไม่พบข้อมูลที่คุณสามารถลบได้";
}

$conn->close();
?>
