<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('connect.php');

// จัดการการลบสินค้า
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ตรวจสอบการลบสินค้า
    if (isset($_POST['remove_detail_id']) && !empty($_POST['remove_detail_id'])) {
        $detail_id = $_POST['remove_detail_id'];

        // ดึง order_ID จาก detail_ID เพื่อนำไปใช้ลบ order หากจำเป็น
        $order_sql = "SELECT order_ID FROM orderdetails WHERE detail_ID = :detail_id";
        $order_stmt = $conn->prepare($order_sql);
        $order_stmt->bindParam(':detail_id', $detail_id, PDO::PARAM_INT);
        $order_stmt->execute();
        $order_id = $order_stmt->fetchColumn();

        // ลบสินค้าออกจาก orderdetails
        $sql = "DELETE FROM orderdetails WHERE detail_ID = :detail_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':detail_id', $detail_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // ตรวจสอบว่า order นี้ยังมีสินค้าเหลืออยู่หรือไม่
            $check_sql = "SELECT COUNT(*) FROM orderdetails WHERE order_ID = :order_id";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $check_stmt->execute();
            $count = $check_stmt->fetchColumn();

            if ($count == 0) {
                // หากไม่มีสินค้าเหลือ ให้ลบออเดอร์
                $delete_order_sql = "DELETE FROM orders WHERE order_ID = :order_id";
                $delete_order_stmt = $conn->prepare($delete_order_sql);
                $delete_order_stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
                $delete_order_stmt->execute();
            }

            echo "<script>alert('ลบสินค้าเรียบร้อยแล้ว');</script>";
        } else {
            echo "<script>alert('ไม่สามารถลบสินค้าได้');</script>";
        }
    } 
    
    // ตรวจสอบการแก้ไขจำนวนสินค้า
    elseif (isset($_POST['new_quantity']) && isset($_POST['edit_detail_id'])) {
        $detail_id = $_POST['edit_detail_id'];
        $new_quantity = $_POST['new_quantity'];

        // อัปเดตจำนวนสินค้าใน orderdetails
        $sql_update_quantity = "UPDATE orderdetails SET Quantity = :new_quantity WHERE detail_ID = :detail_id";
        $stmt_update_quantity = $conn->prepare($sql_update_quantity);
        $stmt_update_quantity->bindParam(':new_quantity', $new_quantity, PDO::PARAM_INT);
        $stmt_update_quantity->bindParam(':detail_id', $detail_id, PDO::PARAM_INT);

        if ($stmt_update_quantity->execute()) {
            echo "<script>alert('แก้ไขจำนวนสินค้าเรียบร้อยแล้ว');</script>";
        } else {
            echo "<script>alert('ไม่สามารถแก้ไขจำนวนสินค้าได้');</script>";
        }
    } else {
        echo "<script>alert('Invalid Request: Missing detail_id or new_quantity');</script>";
    }
}

// เริ่มแสดงผล HTML หลังจากจัดการ header เสร็จสิ้น
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดการสั่งซื้อ</title>
    <style>
        .order-details {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .order-details h2 {
            text-align: center;
        }
        .order-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .order-summary {
            text-align: right;
            margin-top: 20px;
        }
        .remove-button {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .edit-form {
            display: inline;
        }
        .edit-button {
            background-color: #4CAF50; /* Green */
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="order-details">
    <h2>รายละเอียดการสั่งซื้อ</h2>
    <?php
    // ดึงข้อมูลการสั่งซื้อจาก orderdetails
    $sql = "SELECT od.detail_ID, od.order_ID, p.Productname, od.Quantity, od.Price 
            FROM orderdetails od 
            JOIN products p ON od.product_ID = p.product_ID";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $total = 0;
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($orders) {
        foreach ($orders as $order) {
            $subtotal = $order['Quantity'] * $order['Price'];
            $total += $subtotal;
            echo "<div class='order-item'>";
            echo "<h3>" . htmlspecialchars($order['Productname']) . "</h3>";
            echo "<p>จำนวน: " . htmlspecialchars($order['Quantity']) . "</p>";
            echo "<p>ราคา: " . htmlspecialchars($order['Price']) . " บาท</p>";
            echo "<p>รวม: " . number_format($subtotal, 2) . " บาท</p>";
            
            // ฟอร์มแก้ไขจำนวนสินค้า
            echo "<form action='" . htmlspecialchars($_SERVER['PHP_SELF']) . "' method='post' class='edit-form'>";
            echo "<input type='hidden' name='edit_detail_id' value='" . htmlspecialchars($order['detail_ID']) . "'>";
            echo "<label for='new_quantity'>แก้ไขจำนวน:</label>";
            echo "<input type='number' name='new_quantity' value='" . htmlspecialchars($order['Quantity']) . "' min='1' required>"; // เพิ่ม required เพื่อให้กรอกข้อมูล
            echo "<button type='submit' class='edit-button'>แก้ไข</button>";
            echo "</form>";
            
            // ปุ่มลบสำหรับการลบสินค้าใน orderdetails
            echo "<form action='" . htmlspecialchars($_SERVER['PHP_SELF']) . "' method='post' style='display:inline;'>";
            echo "<input type='hidden' name='remove_detail_id' value='" . htmlspecialchars($order['detail_ID']) . "'>";
            echo "<button type='submit' class='remove-button'>ลบสินค้า</button>";
            echo "</form>";
            
            echo "</div>";
        }            

        echo "<div class='order-summary'>";
        echo "<h3>ยอดรวมทั้งหมด: " . number_format($total, 2) . " บาท</h3>";
        echo "</div>";
    } else {
        echo "<p>ไม่มีการสั่งซื้อ</p>";
    }

    // ปิดการเชื่อมต่อ
    $conn = null;
    ?>
</div>
</body>
</html>
