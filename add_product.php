<?php
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // เตรียมคำสั่ง SQL สำหรับเพิ่มสินค้าใหม่
        $sql = "INSERT INTO products (Productname, price, Category, Product_type) 
                VALUES (:Productname, :price, :Category, :Product_type)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':Productname', $_POST['Productname']);
        $stmt->bindParam(':price', $_POST['price']);
        $stmt->bindParam(':Category', $_POST['Category']);
        $stmt->bindParam(':Product_type', $_POST['Product_type']);
        
        // ดำเนินการเพิ่มสินค้า
        if ($stmt->execute()) {
            echo "<p style='color:green;'>เพิ่มสินค้าใหม่เรียบร้อยแล้ว!</p>";
        } else {
            echo "<p style='color:red;'>เกิดข้อผิดพลาดในการเพิ่มสินค้า</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}

// ปิดการเชื่อมต่อ
$conn = null;
?>
