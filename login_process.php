<?php
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM employee WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Print the fetched user array for debugging purposes
        // print_r($user);  // Comment this out in production

        if ($password == $user['Password']) {  // Note the capital 'P'
            $_SESSION['username'] = $user['username'];  // Fix the session key to be 'username'
            $_SESSION['User_level'] = $user['User_level'];  // Set User_level in the session
            $_SESSION['employee_id'] = $user['Employee_ID'];  // เก็บ employee_ID ในเซสชัน
        
            // ตรวจสอบว่าระดับผู้ใช้เป็น manager หรือไม่
            if ($user['User_level'] == 'manager') {
                header("Location: adminindex.php");
            } else {
                header("Location: empindex.php");
            }
            exit();
        }
         else {
            echo "Invalid username or password";
        }
    } else {
        echo "Invalid username or password";
    }
}
?>
