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
                <li><a href="#" onclick="showPage('drinks')">เมนูเครื่องดื่ม</a></li>
                <li><a href="#" onclick="showPage('snacks')">เมนูขนม</a></li>
                <li><a href="#" onclick="showPage('order-details')">รายละเอียดการสั่งซื้อ</a></li>
            </ul>
        </nav>
        <button class="logout-button" onclick="document.location='logout.php'">ล็อกเอาท์</button>
    </header>

    <main>
        <section id="home" class="page">
            <h2>ยินดีต้อนรับสู่ร้านขายกาแฟ</h2>
            <?php include('page/showall.php'); ?>
        </section>

        <section id="drinks" class="page" style="display:none;">
            <h2>เมนูเครื่องดื่ม</h2>
            <?php include('page/showcoffee.php'); ?>
        </section>

        <section id="snacks" class="page" style="display:none;">
            <h2>เมนูขนม</h2>
            <?php include('page/showcake.php'); ?>
        </section>

        <section id="order-details" class="page" style="display:none;">
            <?php include('page/order-details.php'); ?>
        </section>
    </main>

    <footer>
        <p>© 2024 ร้านขายกาแฟ</p>
    </footer>
</body>
</html>
