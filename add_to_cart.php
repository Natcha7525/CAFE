<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// เชื่อมต่อกับฐานข้อมูลโดยใช้ PDO
include('connect.php');

// ตรวจสอบว่ามีการส่งข้อมูลสินค้าเข้ามาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        $employee_id = $_SESSION['employee_id']; // สมมุติว่าเก็บ employee_id ไว้ใน session

        // ตรวจสอบว่ามีสินค้าใน cart สำหรับพนักงานคนนี้หรือไม่
        $sql_check_cart = "SELECT * FROM cart WHERE product_ID = :product_id AND employee_ID = :employee_id";
        $stmt = $conn->prepare($sql_check_cart);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // ถ้ามีสินค้าในตะกร้าแล้ว ให้อัพเดทจำนวนสินค้า
            $sql_update_cart = "UPDATE cart SET quantity = quantity + :quantity WHERE product_ID = :product_id AND employee_ID = :employee_id";
            $stmt_update = $conn->prepare($sql_update_cart);
            $stmt_update->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_update->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_update->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt_update->execute();
        } else {
            // ถ้ายังไม่มีสินค้าในตะกร้า ให้เพิ่มสินค้าใหม่
            $sql_insert_cart = "INSERT INTO cart (employee_ID, product_ID, quantity) VALUES (:employee_id, :product_id, :quantity)";
            $stmt_insert = $conn->prepare($sql_insert_cart);
            $stmt_insert->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt_insert->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_insert->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_insert->execute();
        }

        // ขั้นตอนการเพิ่มข้อมูลใน orderdetails
        // สร้างคำสั่งซื้อใหม่ใน orders
        $sql_insert_order = "INSERT INTO orders (total_amount) VALUES (0)"; // สร้างคำสั่งซื้อใหม่ โดยตั้งยอดรวมไว้เป็น 0
        $stmt_insert_order = $conn->prepare($sql_insert_order);
        $stmt_insert_order->execute();
        
        // ดึง order_ID ที่เพิ่งสร้าง
        $order_id = $conn->lastInsertId();

        // ดึงราคาสินค้าเพื่อคำนวณยอดรวม
        $sql_get_price = "SELECT Price FROM products WHERE product_ID = :product_id";
        $stmt_get_price = $conn->prepare($sql_get_price);
        $stmt_get_price->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt_get_price->execute();
        $product = $stmt_get_price->fetch(PDO::FETCH_ASSOC);
        
        // คำนวณยอดรวมใหม่
        $total_price = $quantity * $product['Price'];

        // เพิ่มข้อมูลใน orderdetails
        $sql_insert_orderdetails = "INSERT INTO orderdetails (order_ID, product_ID, Quantity, Price) VALUES (:order_id, :product_id, :quantity, :price)";
        $stmt_insert_orderdetails = $conn->prepare($sql_insert_orderdetails);
        $stmt_insert_orderdetails->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_insert_orderdetails->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt_insert_orderdetails->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt_insert_orderdetails->bindParam(':price', $total_price, PDO::PARAM_STR);
        $stmt_insert_orderdetails->execute();

        // อัปเดตยอดรวมใน orders
        $sql_update_order = "UPDATE orders SET total_amount = total_amount + :total_price WHERE order_ID = :order_id";
        $stmt_update_order = $conn->prepare($sql_update_order);
        $stmt_update_order->bindParam(':total_price', $total_price, PDO::PARAM_STR);
        $stmt_update_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_update_order->execute();

        // ลดจำนวนสินค้าใน stock (จาก stock_quantity เปลี่ยนเป็น Category)
        $sql_update_stock = "UPDATE products SET Category = Category - :quantity WHERE product_ID = :product_id";
        $stmt_update_stock = $conn->prepare($sql_update_stock);
        $stmt_update_stock->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt_update_stock->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt_update_stock->execute();

        // เปลี่ยนเส้นทางกลับไปยังหน้าก่อนหน้า
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Invalid Request";
    }
}
?>
