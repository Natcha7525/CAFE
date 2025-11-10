<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านขายกาแฟ</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function showPage(pageId) {
            // ซ่อนทุกหน้า
            var pages = document.querySelectorAll('.page');
            pages.forEach(function(page) {
                page.style.display = 'none';
            });

            // แสดงหน้าที่เลือก
            document.getElementById(pageId).style.display = 'block';
        }
        // แสดงหน้าแรกเมื่อโหลดหน้าเว็บ
        window.onload = function() {
            showPage('home');
        }
    </script>
</head>
<body>
    <header>
        <h1>ร้านขายกาแฟ</h1>
        <nav>
            <ul>
                <li><a href="#" onclick="showPage('home')">หน้าแรก</a></li>
                <li><a href="#" onclick="showPage('employee')">จัดการพนักงาน</a></li>
                <li><a href="#" onclick="showPage('supp')">ผู้จัดหา</a></li>
                <li><a href="#" onclick="showPage('menu')">จัดการเมนู</a></li>
                <li><a href="#" onclick="showPage('total')">ยอดขายทั้งหมด</a></li>
                <li><a href="logout.php">ล็อกเอาท์</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="home" class="page">
            <h2>ยินดีต้อนรับสู่ร้านขายกาแฟ</h2>
            
        </section>

        <section id="employee" class="page" style="display:none;">
            <h2>จัดการพนักงาน</h2>
            <?php include('test/employee.php'); ?>
        </section>

        <section id="menu" class="page" style="display:none;">
            <h2>จัดการเมนู</h2>
            <?php include('test/product.php'); ?>
        </section>

        <section id="supp" class="page" style="display:none;">
            <h2>ผู้จัดหา</h2>
            <?php include('test/supplier.php'); ?>
        </section>
        
        <section id="total" class="page" style="display:none;">
            <h2>ยอดขายทั้งหมด</h2>
            <?php include('test/totalsale.php'); ?>
        </section>
    </main>
    <footer>
        <p>© 2024 ร้านขายกาแฟ</p>
    </footer>
</body>
</html>