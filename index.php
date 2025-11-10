<?php 
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ตรวจสอบว่าชื่อผู้ใช้มีอยู่ในฐานข้อมูล
    $stmt = $conn->prepare("SELECT * FROM employee WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // ตรวจสอบรหัสผ่าน
        if ($password == $user['Password']) {
            $_SESSION['username'] = $user['username'];  // เก็บชื่อผู้ใช้ในเซสชัน
            $_SESSION['User_level'] = $user['User_level']; 
            $_SESSION['employee_id'] = $user['Employee_ID'];  // เก็บ employee_id ในเซสชัน

            // เปลี่ยนเส้นทางตามระดับผู้ใช้
            if ($user['User_level'] == 'manager') {
                header("Location: adminindex.php");
            } else {
                header("Location: empindex.php");
            }
            exit();
        } else {
            echo "Invalid username or password";
        }
    } else {
        echo "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ร้านขายกาแฟ</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background-image: url('รุป/istockphoto-1428737062-612x612.jpg'); /* รูปพื้นหลัง */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h1 {
            margin-bottom: 20px;
            color: #3e2723;
            font-size: 2em;
        }

        input[type="text"], input[type="password"] {
            width: 92%;
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 1.1em;
        }

        button {
            background-color: #6d4c41;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            width: 100%;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #5d4037;
        }

        .coffee-icon {
            margin-bottom: 20px;
        }

        p {
            color: #3e2723;
        }

        .footer {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <img src="รุป/depositphotos_118727328-stock-illustration-coffee-logo-icon-vector-Photoroom.png" alt="Coffee Icon" class="coffee-icon" width="100"> <!-- รูปกาแฟน่ารัก -->
    <h1>เข้าสู่ระบบ</h1>
    <form method="POST" action="">
        <input type="text" name="username" required placeholder="Username">
        <input type="password" name="password" required placeholder="Password">
        <button type="submit">Login</button>
    </form>
    <div class="footer">
        <p>© 2024 ร้านขายกาแฟ</p>
    </div>
</div>

</body>
</html>
