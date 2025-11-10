<?php
session_start();
session_unset(); // ลบข้อมูลในเซสชันทั้งหมด
session_destroy(); // ทำลายเซสชัน
header('Location: index.php'); // เปลี่ยนเส้นทางไปยังหน้าเข้าสู่ระบบ
exit();
?>
