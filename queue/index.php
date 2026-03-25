<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>014-Pawekorn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>CRUD ข้อมูลการจองคิวสำหรับ จนท.เท่านั้น!!!</h2>
            <a href="add_queue.php" class="btn btn-info text-white">+เพิ่มข้อมูลการจองคิว</a>
        </div>

        <table class="table table-bordered table-striped text-center align-middle">
            <thead>
                <tr>
                    <th>วันที่จองเข้ารับการรักษา</th>
                    <th>รหัสคิว</th>
                    <th>ชื่อ - นามสกุล</th>
                    <th>เพศ</th>
                    <th>ภาพผู้ป่วย</th>
                    <th>สถานะคิว</th>
                    <th>แก้ไข</th>
                    <th>ลบ</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $sql = "SELECT q.queue_id, q.queue_date, q.status, p.fullname, p.gender, p.image_file 
                    FROM queues q 
                    JOIN patients p ON q.citizen_id = p.citizen_id 
                    ORDER BY q.queue_date ASC, q.queue_id ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['queue_date'] . "</td>";
                        echo "<td>" . $row['queue_id'] . "</td>";
                        echo "<td>" . $row['fullname'] . "</td>";
                        echo "<td>" . $row['gender'] . "</td>";

                        echo "<td><img src='images/" . $row['image_file'] . "' alt='Patient' width='50' height='50' style='object-fit:cover;' onerror=\"this.src='https://via.placeholder.com/50'\"></td>";
                        echo "<td>" . $row['status'] . "</td>";
                        echo "<td><a href='edit_queue.php?id=" . $row['queue_id'] . "' class='btn btn-warning btn-sm'>แก้ไข</a></td>";
                        echo "<td><a href='delete_queue.php?id=" . $row['queue_id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"ยืนยันการลบข้อมูลคิวนี้?\")'>ลบ</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>ไม่มีข้อมูล</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>