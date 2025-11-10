<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('connect.php');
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
    </style>
</head>
<body>
<div class="order-details">
    <h2>รายละเอียดการสั่งซื้อ</h2>
    <?php
    // ดึงข้อมูลการสั่งซื้อจาก orderdetails โดยรวมสินค้าตาม order_ID
    $sql = "SELECT p.Productname, SUM(od.Quantity) AS TotalQuantity, 
            AVG(od.Price) AS AveragePrice
            FROM orderdetails od 
            JOIN products p ON od.product_ID = p.product_ID
            GROUP BY p.Productname";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $total = 0;
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($orders) {
        foreach ($orders as $order) {
            $subtotal = $order['TotalQuantity'] * $order['AveragePrice'];
            $total += $subtotal;
            echo "<div class='order-item'>";
            echo "<h3>" . htmlspecialchars($order['Productname']) . "</h3>";
            echo "<p>จำนวน: " . htmlspecialchars($order['TotalQuantity']) . "</p>";
            echo "<p>ราคา: " . number_format($order['AveragePrice'], 2) . " บาท</p>";
            echo "<p>รวม: " . number_format($subtotal, 2) . " บาท</p>";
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
