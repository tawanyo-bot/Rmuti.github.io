<?php
session_name("USERSESSID");  // แยก session
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// ถ้ามีการกดปุ่ม save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $user_id = $_SESSION['user_id'];
    $parentName = $_POST['parentName'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $studentName = $_POST['studentName'];
    $idcard = $_POST['idcard'];
    $classYear = $_POST['classYear'];
    $major = $_POST['major'];
    $eduYear = $_POST['eduYear'];
    $parentId = $_POST['parentId'];
    $relation = $_POST['relation'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $classGroup = $_POST['classGroup'];
    $uniformFee = $_POST['uniformFee'];
    $supplyFee = $_POST['supplyFee'];
    $email = $_POST['email'];
    $bankAccount = $_POST['bankAccount'];
    $bankName = $_POST['bankName'];
    $note = $_POST['note'];
    $consent = isset($_POST['consent']) ? 1 : 0;

    // สร้างโฟลเดอร์ uploads ถ้ายังไม่มี
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // ฟังก์ชันบันทึกไฟล์
    function uploadFile($fieldName, $upload_dir) {
        if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === 0) {
            $ext = pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION);
            $newName = uniqid($fieldName . '_') . '.' . $ext;
            $targetPath = $upload_dir . $newName;
            move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath);
            return $targetPath;
        }
        return null;
    }

    $idcard_file = uploadFile('idcard_file', $upload_dir);
    $house_file = uploadFile('house_file', $upload_dir);
    $transfer_slip = uploadFile('transfer_slip', $upload_dir);

    // บันทึกลงฐานข้อมูล
    $sql = "INSERT INTO borrow_forms (
        user_id, parentName, phone, address, studentName, idcard,
        classYear, major, eduYear, parentId, relation, dob, age,
        classGroup, uniformFee, supplyFee, email, bankAccount,
        bankName, note, consent, idcard_file, house_file, transfer_slip
    ) VALUES (
        '$user_id', '$parentName', '$phone', '$address', '$studentName', '$idcard',
        '$classYear', '$major', '$eduYear', '$parentId', '$relation', '$dob', '$age',
        '$classGroup', '$uniformFee', '$supplyFee', '$email', '$bankAccount',
        '$bankName', '$note', '$consent', 
        '$idcard_file', '$house_file', '$transfer_slip'
    )";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        // พาไปหน้าพิมพ์
        header("Location: print_form.php?id=$last_id");
        exit();
    } else {
        echo "<script>alert('บันทึกไม่สำเร็จ: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ฟอร์มนักเรียน — ระบบฟอร์มนักเรียน</title>
    <style>
        :root {
            --blue: #edaf51;
            --muted: #6b7280;
        }
        * { box-sizing: border-box; font-family: "TH Sarabun New", Arial, sans-serif; }
        body { margin:0; background:#f4f9ff; color:#123; }
        .navbar { background:var(--blue); color:#fff; padding:12px 20px; display:flex; align-items:center; justify-content:space-between; gap:12px; position:relative; }
        .brand { display:flex; align-items:center; gap:12px; }
        .navlinks { display:flex; gap:12px; }
        .navlinks a { color:#fff; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; }
        .navlinks a:hover { background: rgba(255,255,255,0.2); }
        .hamburger { display:none; flex-direction:column; justify-content:space-between; width:25px; height:20px; cursor:pointer; }
        .hamburger div { height:3px; background:#fff; border-radius:2px; }
        @media (max-width:768px) {
            .navlinks { display:none; flex-direction:column; gap:0; background:var(--blue); position:absolute; top:60px; right:0; width:200px; border-radius:0 0 8px 8px; overflow:hidden; z-index:1000; }
            .navlinks a { padding:12px 16px; border-bottom:1px solid rgba(255,255,255,0.2); }
            .hamburger { display:flex; }
        }
        .navlinks.active { display:flex !important; }
        .container { max-width:1000px; margin:28px auto; background:#fff; padding:22px; border-radius:12px; box-shadow:0 8px 24px rgba(8,40,80,0.05); }
        h1 { color:var(--blue); margin-top:0; }
        label { display:block; margin-top:12px; font-weight:700; }
        .input, textarea, select { width:100%; padding:10px; border:1px solid #e6eef9; border-radius:8px; margin-top:6px; font-size:15px; }
        .row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .full { grid-column:1 / -1; }
        .fieldset { border:1px solid #e6eef9; padding:12px; border-radius:8px; margin-top:12px; }
        .btn { padding:10px 16px; background:var(--blue); color:#fff; border:0; border-radius:8px; cursor:pointer; margin-top:14px; }
        .btn:hover { opacity:0.9; }
        .note { color:var(--muted); font-size:13px; margin-top:8px; }
        .preview-img { max-width:100%; margin-top:6px; display:none; border:1px solid #ccc; padding:4px; border-radius:6px; }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="brand">
            <img src="https://www.surin.rmuti.ac.th/th/ShowePic/RMUTI2.png" alt="โลโก้ RMUTI" style="height:60px; margin-right:12px;">
            <div style="font-weight:700">ฟอร์มเบิกเงิน</div>
        </div>
        <div class="hamburger" onclick="toggleMenu()">
            <div></div><div></div><div></div>
        </div>
        <div class="navlinks">
            <a href="history.php">ประวัติ</a>
            <a href="logout.php">ออกจากระบบ</a>
        </div>
    </div>

    <main class="container">
        <h1>ฟอร์มนักเรียน — กรอกข้อมูล</h1>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div><label>ชื่อผู้ปกครอง</label><input name="parentName" class="input" type="text" required /></div>
                <div><label>โทรศัพท์</label><input name="phone" class="input" type="text" maxlength="15" required /></div>
                <div class="full"><label>ที่อยู่</label><textarea name="address" rows="3" required></textarea></div>
                <div><label>นักเรียนชื่อ</label><input name="studentName" class="input" type="text" required /></div>
                <div><label>เลขบัตรประชาชน</label><input name="idcard" class="input" type="text" required /></div>
                <div>
                    <label>ระดับชั้น/ปี</label>
                    <select name="classYear" class="input" required>
                        <option value="">-- เลือกชั้นปี --</option>
                        <option value="ปวช.1">ปวช.1</option>
                        <option value="ปวช.2">ปวช.2</option>
                        <option value="ปวช.3">ปวช.3</option>
                        <option value="ปวส.1">ปวส.1</option>
                        <option value="ปวส.2">ปวส.2</option>
                    </select>
                </div>
                <div>
                    <label>สาขา</label>
                    <select name="major" class="input" required>
                        <option value="">-- เลือกสาขา --</option>
                        <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
                        <option value="การตลาด">การตลาด</option>
                        <option value="บัญชี">บัญชี</option>
                        <option value="ไฟฟ้า">ไฟฟ้า</option>
                        <option value="ช่างยนต์">ช่างยนต์</option>
                    </select>
                </div>
                <div><label>ปีการศึกษา</label><input name="eduYear" class="input" value="2568" /></div>
            </div>

            <div class="fieldset">
                <strong>ข้อมูลเพิ่มเติม</strong>
                <div class="row" style="margin-top:8px">
                    <div><label>เลขบัตรประชาชนผู้ปกครอง</label><input name="parentId" class="input" type="text" /></div>
                    <div>
                        <label>ความสัมพันธ์กับนักเรียน</label>
                        <select name="relation" class="input">
                            <option value="">-- เลือก --</option>
                            <option value="บิดา">บิดา</option>
                            <option value="มารดา">มารดา</option>
                            <option value="ผู้ปกครอง">ผู้ปกครอง</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div><label>วันเกิดนักเรียน</label><input type="date" name="dob" class="input" /></div>
                    <div><label>อายุ</label><input name="age" class="input" type="number" /></div>
                </div>
                <div><label>ห้อง/กลุ่มเรียน</label><input name="classGroup" class="input" type="text" /></div>
            </div>

            <div class="fieldset">
                <strong>รายการค่าใช้จ่าย</strong>
                <div class="row" style="margin-top:8px">
                    <div><label>ค่าเครื่องแบบ</label><input name="uniformFee" class="input" type="number" value="950" /></div>
                    <div><label>ค่าอุปกรณ์</label><input name="supplyFee" class="input" type="number" value="260" /></div>
                </div>
            </div>

            <div class="fieldset">
                <strong>ข้อมูลการโอนเงิน (KTB)</strong>
                <label>อีเมล</label><input name="email" class="input" type="email" />
                <div class="row">
                    <div><label>เลขบัญชีผู้ปกครอง</label><input name="bankAccount" class="input" type="text" /></div>
                    <div><label>ชื่อบัญชี</label><input name="bankName" class="input" type="text" /></div>
                </div>
                <label>หมายเหตุ</label><textarea name="note" rows="3" class="input"></textarea>
            </div>

            <div class="fieldset">
                <strong>แนบเอกสารประกอบ</strong>
                <div class="row" style="margin-top:8px">
                    <div>
                        <label>สำเนาบัตรประชาชน</label>
                        <input type="file" name="idcard_file" accept="image/*" class="input" required onchange="previewImage(event,'idcardPreview')" />
                        <img id="idcardPreview" class="preview-img" />
                    </div>
                    <div>
                        <label>สำเนาทะเบียนบ้าน</label>
                        <input type="file" name="house_file" accept="image/*" class="input" required onchange="previewImage(event,'housePreview')" />
                        <img id="housePreview" class="preview-img" />
                    </div>
                   
            <div class="fieldset">
                <input type="checkbox" name="consent" id="consent" />
                <label for="consent">ข้าพเจ้ายินยอมให้ใช้ข้อมูลตามรายละเอียดที่ระบุ</label>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <button class="btn" type="submit" name="save">บันทึก & พิมพ์เอกสาร</button>
            </div>
        </form>

    </main>

    <script>
        function toggleMenu() {
            document.querySelector('.navlinks').classList.toggle('active');
        }

        function previewImage(event, previewId) {
            const input = event.target;
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>

</html>
