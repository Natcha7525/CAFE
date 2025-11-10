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
    <title>Product Display</title>
    <style>
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .product {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .product-form {
            margin-bottom: 20px;
            display: none; /* ฟอร์มเริ่มต้นไม่แสดง */
        }
        .product-form input[type="text"],
        .product-form input[type="number"],
        .product-form select {
            padding: 5px;
            margin: 5px 0;
        }
        .product-form button {
            padding: 5px 10px;
            cursor: pointer;
        }
        .add-product-form {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
    <script>
        function toggleEditForm(productId) {
            var form = document.getElementById('edit-form-' + productId);
            form.style.display = form.style.display === 'block' ? 'none' : 'block';
        }
    </script>
</head>
<body>
    <?php
    include('connect.php');

    // ตรวจสอบการลบสินค้า
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product_id'])) {
        try {
            $conn->beginTransaction();

            // ลบรายการที่เกี่ยวข้องในตาราง cart ก่อน
            $delete_cart_sql = "DELETE FROM cart WHERE product_ID = :product_id";
            $delete_cart_stmt = $conn->prepare($delete_cart_sql);
            $delete_cart_stmt->bindParam(':product_id', $_POST['delete_product_id']);
            $delete_cart_stmt->execute();

            // ลบสินค้าในตาราง products
            $delete_product_sql = "DELETE FROM products WHERE product_ID = :product_id";
            $delete_product_stmt = $conn->prepare($delete_product_sql);
            $delete_product_stmt->bindParam(':product_id', $_POST['delete_product_id']);
            $delete_product_stmt->execute();

            $conn->commit();
            echo "<p style='color:green;'>ลบสินค้าเรียบร้อยแล้ว!</p>";
        } catch (PDOException $e) {
            $conn->rollBack();
            if ($e->getCode() == 23000) { // หากเกิดการละเมิดข้อจำกัดความสมบูรณ์ของข้อมูล
                echo "<p style='color:red;'>ไม่สามารถลบสินค้าได้เนื่องจากมีการใช้งานในตะกร้าสินค้า</p>";
            } else {
                echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
            }
        }
    }

    // ตรวจสอบการแก้ไขสินค้า
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
        try {
            $sql = "UPDATE products SET Productname = :Productname, price = :price, Category = :Category, Product_type = :Product_type WHERE product_ID = :product_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':Productname', $_POST['Productname']);
            $stmt->bindParam(':price', $_POST['price']);
            $stmt->bindParam(':Category', $_POST['Category']);
            $stmt->bindParam(':Product_type', $_POST['Product_type']);
            $stmt->bindParam(':product_id', $_POST['product_id']);
            $stmt->execute();
            echo "<p style='color:green;'>อัปเดตข้อมูลสำเร็จ!</p>";
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    // ดึงข้อมูลสินค้าทั้งหมด
    try {
        $sql = "SELECT * FROM products";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            echo "<div class='product-grid'>"; // เริ่มต้นกริด
            foreach ($result as $row) {
                echo "<div class='product'>";
                echo "<h3>" . htmlspecialchars($row["Productname"]) . "</h3>";
                echo "<p>รหัสสินค้า: " . htmlspecialchars($row["product_ID"]) . "</p>";
                echo "<p>ราคา: " . htmlspecialchars($row["Price"]) . " บาท</p>";
                echo "<p>คงเหลือ: " . htmlspecialchars($row["Category"]) . " ชิ้น</p>";
                echo "<p>ประเภทสินค้า: " . htmlspecialchars($row["Product_type"]) . "</p>";

                // ฟอร์มลบสินค้า
                echo "<form action='' method='post' style='display:inline;'>";
                echo "<input type='hidden' name='delete_product_id' value='" . htmlspecialchars($row["product_ID"]) . "'>";
                echo "<button type='submit'>ลบสินค้า</button>";
                echo "</form>";

                // ปุ่มแก้ไข
                echo "<button onclick='toggleEditForm(" . htmlspecialchars($row["product_ID"]) . ")'>แก้ไขสินค้า</button>";

                // ฟอร์มแก้ไข
                echo "<div id='edit-form-" . htmlspecialchars($row["product_ID"]) . "' class='product-form'>";
                echo "<form action='' method='POST'>";
                echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row["product_ID"]) . "'>";
                echo "<label for='Productname'>ชื่อสินค้า:</label>";
                echo "<input type='text' name='Productname' value='" . htmlspecialchars($row["Productname"]) . "' required><br>";
                echo "<label for='price'>ราคา:</label>";
                echo "<input type='number' name='price' value='" . htmlspecialchars($row["Price"]) . "' required><br>";
                echo "<label for='Category'>คงเหลือ:</label>";
                echo "<input type='number' name='Category' value='" . htmlspecialchars($row["Category"]) . "' required><br>";
                echo "<label for='Product_type'>ประเภทสินค้า:</label>";
                echo "<select id='Product_type' name='Product_type' required>";
                echo "<option value='coffee'" . ($row["Product_type"] == 'coffee' ? ' selected' : '') . ">coffee</option>";
                echo "<option value='cake'" . ($row["Product_type"] == 'cake' ? ' selected' : '') . ">cake</option>";
                echo "<option value='snak'" . ($row["Product_type"] == 'snak' ? ' selected' : '') . ">snak</option>";
                echo "</select><br>";
                echo "<button type='submit'>บันทึกการเปลี่ยนแปลง</button>";
                echo "</form>";
                echo "</div>"; // จบฟอร์มแก้ไข
                echo "</div>"; // จบซัพพลายเออร์
            }
            echo "</div>"; // ปิดกริด
        } else {
            echo "<p>ไม่มีสินค้า</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
    
    // ปิดการเชื่อมต่อ
    $conn = null;
    ?>
    
    <!-- ฟอร์มเพิ่มสินค้าใหม่ -->
    <div class="add-product-form">
        <h3>เพิ่มสินค้าใหม่</h3>
        <form action="add_product.php" method="post">
            <label for="Productname">ชื่อสินค้า:</label>
            <input type="text" id="Productname" name="Productname" required><br>
            <label for="price">ราคา:</label>
            <input type="number" id="price" name="price" required><br>
            <label for="Category">คงเหลือ:</label>
            <input type="number" id="Category" name="Category" required><br>
            <label for="Product_type">ประเภทสินค้า:</label>
            <select id="Product_type" name="Product_type" required>
                <option value='coffee'>coffee</option>
                <option value='cake'>cake</option>
                <option value='snak'>snak</option>
            </select><br>
            <button type="submit">เพิ่มสินค้า</button>
        </form>
    </div>
</body>
</html>
