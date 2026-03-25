<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $queue_date = $_POST['queue_date'];
    $citizen_id = $_POST['citizen_id'];


    $sql = "INSERT INTO queues (queue_date, citizen_id, status) VALUES ('$queue_date', '$citizen_id', 'รอเข้ารับการรักษา')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('เพิ่มข้อมูลคิวสำเร็จ'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: รหัสบัตรประชาชนนี้อาจไม่มีในระบบ');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>014-Pawekorn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5" style="max-width: 400px;">
        <h2 class="mb-4">ฟอร์มเพิ่มข้อมูลคิว</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <input type="date" class="form-control" name="queue_date" required>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="หมายเลขคิว (รันอัตโนมัติ)" disabled>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" name="citizen_id" placeholder="รหัสบัตรประชาชน" required maxlength="13">
            </div>
            <button type="submit" class="btn btn-light border px-4">Submit</button>
            <a href="index.php" class="btn btn-link">กลับหน้าหลัก</a>
        </form>
    </div>
</body>

</html>