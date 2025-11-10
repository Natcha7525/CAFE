<?php
// เริ่มต้น session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('connect.php');

// ตรวจสอบการเข้าสู่ระบบ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // ตรวจสอบข้อมูลการเข้าสู่ระบบ
        $sql = "SELECT * FROM employees WHERE username = :username AND password = :password";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);

        try {
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['employee_id'] = $user['Employee_ID'];
                header("Location: empindex.php");
                exit();
            } else {
                echo "Invalid login";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
    }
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
        .quantity-controls {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .quantity-controls button {
            width: 30px;
            height: 30px;
            font-size: 18px;
        }
        .quantity-controls input {
            width: 50px;
            height: 24px;
            text-align: center;
        }
    </style>
    <script>
        function updateQuantity(input, delta) {
            let value = parseInt(input.value) || 0;
            value += delta;
            if (value < 1) value = 1;
            input.value = value;
        }
    </script>
</head>
<body>
    <?php
    include('connect.php');

    try {
        $sql = "SELECT product_ID, Productname, price, Category FROM products WHERE Product_type IN ('cake','snak')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            echo "<div class='product-grid'>";
            foreach ($result as $row) {
                echo "<div class='product'>";
                echo "<h3>" . htmlspecialchars($row["Productname"]) . "</h3>";
                echo "<p>ราคา: " . htmlspecialchars($row["price"]) . " บาท</p>";
                echo "<p>คงเหลือ: " . htmlspecialchars($row["Category"]) . " ชิ้น</p>";
                echo "<form action='add_to_cart.php' method='post' onsubmit='alert(\"เพิ่มสินค้าลงในตะกร้าสำเร็จ!\")'>";
                echo "<input type='hidden' name='price' value='" . htmlspecialchars($row["price"]) . "'>";
                echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row["product_ID"]) . "'>";
                echo "<div class='quantity-controls'>";
                echo "<button type='button' onclick='updateQuantity(this.nextElementSibling, -1)'>-</button>";
                echo "<input type='number' name='quantity' value='1' min='1'>";
                echo "<button type='button' onclick='updateQuantity(this.previousElementSibling, 1)'>+</button>";
                echo "</div>";
                echo "<button type='submit'>เพิ่มลงในตะกร้า</button>";
                echo "</form>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "ไม่มีสินค้า";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    // ปิดการเชื่อมต่อ
    $conn = null;
    ?>

    <!-- การเพิ่มสินค้าลงตะกร้า -->
    <?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // ตรวจสอบว่ามีการส่งข้อมูลสินค้าเข้ามาหรือไม่
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['product_id'])) {
            $product_id = $_POST['product_id'];
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
            $employee_id = $_SESSION['employee_id'];

            // ตรวจสอบว่ามีสินค้าใน cart หรือไม่
            $sql_check_cart = "SELECT * FROM cart WHERE product_ID = :product_id AND employee_ID = :employee_id";
            $stmt = $conn->prepare($sql_check_cart);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                // อัพเดทจำนวนสินค้า
                $sql_update_cart = "UPDATE cart SET quantity = quantity + :quantity WHERE product_ID = :product_id AND employee_ID = :employee_id";
                $stmt_update = $conn->prepare($sql_update_cart);
                $stmt_update->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $stmt_update->bindParam(':product_id', $product_id, PDO::PARAM_INT);
                $stmt_update->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
                $stmt_update->execute();
            } else {
                // เพิ่มสินค้าใหม่ใน cart
                $sql_insert_cart = "INSERT INTO cart (employee_ID, product_ID, quantity) VALUES (:employee_id, :product_id, :quantity)";
                $stmt_insert = $conn->prepare($sql_insert_cart);
                $stmt_insert->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
                $stmt_insert->bindParam(':product_id', $product_id, PDO::PARAM_INT);
                $stmt_insert->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $stmt_insert->execute();
            }

            // เพิ่มข้อมูลใน orderdetails
            $sql_insert_order = "INSERT INTO orders (total_amount) VALUES (0)";
            $stmt_insert_order = $conn->prepare($sql_insert_order);
            $stmt_insert_order->execute();

            $order_id = $conn->lastInsertId();

            $sql_get_price = "SELECT Price FROM products WHERE product_ID = :product_id";
            $stmt_get_price = $conn->prepare($sql_get_price);
            $stmt_get_price->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_get_price->execute();
            $product = $stmt_get_price->fetch(PDO::FETCH_ASSOC);

            $total_price = $quantity * $product['Price'];

            $sql_insert_orderdetails = "INSERT INTO orderdetails (order_ID, product_ID, Quantity, Price) VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt_insert_orderdetails = $conn->prepare($sql_insert_orderdetails);
            $stmt_insert_orderdetails->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_insert_orderdetails->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_insert_orderdetails->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_insert_orderdetails->bindParam(':price', $total_price, PDO::PARAM_STR);
            $stmt_insert_orderdetails->execute();

            $sql_update_order = "UPDATE orders SET total_amount = total_amount + :total_price WHERE order_ID = :order_id";
            $stmt_update_order = $conn->prepare($sql_update_order);
            $stmt_update_order->bindParam(':total_price', $total_price, PDO::PARAM_STR);
            $stmt_update_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_update_order->execute();

            // กลับไปยังหน้าก่อนหน้า
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
        }
    }
    ?>
</body>
</html>
