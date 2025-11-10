<?php
// เริ่มต้น session หากยังไม่ได้เริ่ม
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Management</title>
    <style>
        .supplier-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .supplier {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .supplier-form {
            margin-bottom: 20px;
            display: none; /* ฟอร์มเริ่มต้นไม่แสดง */
        }
        .supplier-form input, .supplier-form select {
            padding: 5px;
            margin: 5px 0;
        }
        .supplier-form button {
            padding: 5px 10px;
            cursor: pointer;
        }
        .add-supplier-form {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
    <script>
        function toggleEditForm(supplierId) {
            console.log("Toggle Edit Form for Supplier ID:", supplierId);
            var form = document.getElementById('edit-form-' + supplierId);
            
            // ปิดฟอร์มอื่นๆ
            var forms = document.querySelectorAll('.supplier-form');
            forms.forEach(function(f) {
                if (f !== form) {
                    f.style.display = 'none'; // ซ่อนฟอร์มที่ไม่ใช่ฟอร์มปัจจุบัน
                }
            });

            // เปลี่ยนสถานะการแสดงฟอร์มปัจจุบัน
            if (form) {
                form.style.display = (form.style.display === 'block') ? 'none' : 'block';
            } else {
                console.error("Form not found for Supplier ID:", supplierId);
            }
        }

        function updateSupplierList(supplierId) {
            var supplierElement = document.getElementById('supplier-' + supplierId);
            if (supplierElement) {
                supplierElement.remove(); // ลบซัพพลายเออร์จาก DOM
            }
        }
    </script>
</head>
<body>
    <?php
    include('connect.php');

    // ตรวจสอบการเพิ่มซัพพลายเออร์
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['SupName'])) {
        try {
            // ตรวจสอบว่า Product_ID มีอยู่ใน products หรือไม่
            $product_ID = $_POST['product_ID'];
            $productCheck = $conn->prepare("SELECT * FROM products WHERE product_ID = :product_ID");
            $productCheck->bindParam(':product_ID', $product_ID);
            $productCheck->execute();

            if ($productCheck->rowCount() > 0) {
                // เพิ่มซัพพลายเออร์
                $sql = "INSERT INTO suppliers (SupName, Phone, SupAddress, Product_ID, Quantity, UnitPrice, Delivery_Date) 
                        VALUES (:SupName, :Phone, :SupAddress, :Product_ID, :Quantity, :UnitPrice, :Delivery_Date)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':SupName', $_POST['SupName']);
                $stmt->bindParam(':Phone', $_POST['Phone']);
                $stmt->bindParam(':SupAddress', $_POST['SupAddress']);
                $stmt->bindParam(':Product_ID', $product_ID);
                $stmt->bindParam(':Quantity', $_POST['Quantity']);
                $stmt->bindParam(':UnitPrice', $_POST['UnitPrice']);
                $stmt->bindParam(':Delivery_Date', $_POST['Delivery_Date']);
                $stmt->execute();
                echo "<p style='color:green;'>เพิ่มซัพพลายเออร์สำเร็จ!</p>";
            } else {
                echo "<p style='color:red;'>ไม่พบ product_ID ที่ระบุในตาราง products: <strong>" . htmlspecialchars($product_ID) . "</strong></p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    // ตรวจสอบการแก้ไขข้อมูลซัพพลายเออร์
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supplier_id'])) {
        try {
            // อัปเดตข้อมูลซัพพลายเออร์
            $sql = "UPDATE suppliers 
                    SET SupName = :SupName, Phone = :Phone, SupAddress = :SupAddress, Product_ID = :Product_ID, Quantity = :Quantity, UnitPrice = :UnitPrice, Delivery_Date = :Delivery_Date
                    WHERE Supplier_ID = :supplier_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':SupName', $_POST['SupName']);
            $stmt->bindParam(':Phone', $_POST['Phone']);
            $stmt->bindParam(':SupAddress', $_POST['SupAddress']);
            $stmt->bindParam(':Product_ID', $_POST['product_ID']);
            $stmt->bindParam(':Quantity', $_POST['Quantity']);
            $stmt->bindParam(':UnitPrice', $_POST['UnitPrice']);
            $stmt->bindParam(':Delivery_Date', $_POST['Delivery_Date']);
            $stmt->bindParam(':supplier_id', $_POST['supplier_id']);
            $stmt->execute();
            echo "<p style='color:green;'>อัปเดตข้อมูลซัพพลายเออร์สำเร็จ!</p>";
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    // ตรวจสอบการลบซัพพลายเออร์
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_supplier_id'])) {
        try {
            $sql = "DELETE FROM suppliers WHERE Supplier_ID = :supplier_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':supplier_id', $_POST['delete_supplier_id']);
            $stmt->execute();
            echo "<p style='color:green;'>ลบซัพพลายเออร์สำเร็จ!</p>";
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    // ดึงข้อมูลซัพพลายเออร์ทั้งหมด
    try {
        $sql = "SELECT suppliers.*, products.Productname 
                FROM suppliers 
                JOIN products ON suppliers.Product_ID = products.product_ID;";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            echo "<div class='supplier-grid'>";
            foreach ($result as $row) {
                echo "<div class='supplier' id='supplier-" . htmlspecialchars($row["Supplier_ID"]) . "'>";
                echo "<h3>" . htmlspecialchars($row["SupName"] ?? '') . "</h3>";
                echo "<p>โทร: " . htmlspecialchars($row["Phone"] ?? '') . "</p>";
                echo "<p>ที่อยู่: " . htmlspecialchars($row["SupAddress"] ?? '') . "</p>";
                echo "<p>สินค้า: " . htmlspecialchars($row["Productname"] ?? '') . "</p>";
                echo "<p>จำนวน: " . htmlspecialchars($row["Quantity"] ?? '') . "</p>";
                echo "<p>ราคา: " . htmlspecialchars($row["UnitPrice"] ?? '') . "</p>";
                echo "<p>วันที่จัดส่ง: " . htmlspecialchars($row["Delivery_Date"] ?? '') . "</p>";

                // ปุ่มแก้ไข
                echo "<button onclick='toggleEditForm(" . htmlspecialchars($row["Supplier_ID"]) . ")'>แก้ไข</button>";

                // ฟอร์มแก้ไข
                echo "<div id='edit-form-" . htmlspecialchars($row["Supplier_ID"]) . "' class='supplier-form'>";
                echo "<form action='' method='post'>";
                echo "<input type='hidden' name='supplier_id' value='" . htmlspecialchars($row["Supplier_ID"]) . "'>";
                echo "<label for='SupName'>ชื่อซัพพลายเออร์:</label>";
                echo "<input type='text' name='SupName' value='" . htmlspecialchars($row["SupName"]) . "' required><br>";
                echo "<label for='Phone'>โทร:</label>";
                echo "<input type='text' name='Phone' value='" . htmlspecialchars($row["Phone"]) . "' required><br>";
                echo "<label for='SupAddress'>ที่อยู่:</label>";
                echo "<input type='text' name='SupAddress' value='" . htmlspecialchars($row["SupAddress"]) . "' required><br>";
                echo "<label for='product_ID'>สินค้า:</label>";
                echo "<input type='text' name='product_ID' value='" . htmlspecialchars($row["Product_ID"]) . "' required><br>";
                echo "<label for='Quantity'>จำนวน:</label>";
                echo "<input type='number' name='Quantity' value='" . htmlspecialchars($row["Quantity"]) . "' required><br>";
                echo "<label for='UnitPrice'>ราคา:</label>";
                echo "<input type='number' name='UnitPrice' value='" . htmlspecialchars($row["UnitPrice"]) . "' required><br>";
                echo "<label for='Delivery_Date'>วันที่จัดส่ง:</label>";
                echo "<input type='date' name='Delivery_Date' value='" . htmlspecialchars($row["Delivery_Date"]) . "' required><br>";
                echo "<button type='submit'>บันทึกการเปลี่ยนแปลง</button>";
                echo "</form>";
                echo "</div>"; // ปิด div สำหรับฟอร์มแก้ไข

                // ปุ่มลบ
                echo "<form action='' method='post' style='display:inline;'>";
                echo "<input type='hidden' name='delete_supplier_id' value='" . htmlspecialchars($row["Supplier_ID"]) . "'>";
                echo "<button type='submit' onclick='return confirm(\"คุณแน่ใจหรือไม่ว่าต้องการลบซัพพลายเออร์นี้?\");'>ลบ</button>";
                echo "</form>";
                echo "</div>"; // ปิด div สำหรับซัพพลายเออร์
            }
            echo "</div>"; // ปิด div สำหรับ grid ซัพพลายเออร์
        } else {
            echo "<p>ไม่พบซัพพลายเออร์ใด ๆ</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
    ?>

    <div class="add-supplier-form">
        <h3>เพิ่มซัพพลายเออร์</h3>
        <form action="" method="post">
            <label for="SupName">ชื่อซัพพลายเออร์:</label>
            <input type="text" name="SupName" required><br>
            <label for="Phone">โทร:</label>
            <input type="text" name="Phone" required><br>
            <label for="SupAddress">ที่อยู่:</label>
            <input type="text" name="SupAddress" required><br>
            <label for="product_ID">สินค้า:</label>
            <input type="text" name="product_ID" required><br>
            <label for="Quantity">จำนวน:</label>
            <input type="number" name="Quantity" required><br>
            <label for="UnitPrice">ราคา:</label>
            <input type="number" name="UnitPrice" required><br>
            <label for="Delivery_Date">วันที่จัดส่ง:</label>
            <input type="date" name="Delivery_Date" required><br>
            <button type="submit">เพิ่มซัพพลายเออร์</button>
        </form>
    </div>
</body>
</html>
