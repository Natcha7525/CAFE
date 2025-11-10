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
    <title>Employee Management</title>
    <style>
        .employee-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .employee {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .employee-form {
            margin-bottom: 20px;
            display: none;
        }
        .employee-form input[type="text"], .employee-form input[type="number"], .employee-form select {
            padding: 5px;
            margin: 5px 0;
        }
        .employee-form button {
            padding: 5px 10px;
            cursor: pointer;
        }
        .add-employee-form {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
    <script>
        function toggleEditForm(employeeId) {
            var form = document.getElementById('edit-form-' + employeeId);
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <?php
    include('connect.php');

    // ตรวจสอบการเพิ่มพนักงาน
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_employee') {
        try {
            $sql = "INSERT INTO employee (Employee_name, Phonenumber, Department_name, Salary, Username, Password, User_level) 
                    VALUES (:Employee_name, :Phonenumber, :Department_name, :Salary, :Username, :Password, :User_level)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':Employee_name', $_POST['Employee_name']);
            $stmt->bindParam(':Phonenumber', $_POST['Phonenumber']);
            $stmt->bindParam(':Department_name', $_POST['Department_name']);
            $stmt->bindParam(':Salary', $_POST['Salary']);
            $stmt->bindParam(':Username', $_POST['Username']);
            $stmt->bindParam(':Password', $_POST['Password']); // ไม่เข้ารหัส
            $stmt->bindParam(':User_level', $_POST['User_level']);
            $stmt->execute();
            echo "เพิ่มพนักงานใหม่สำเร็จ!";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // ตรวจสอบการแก้ไขพนักงาน
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employee_id'])) {
        try {
            // ตรวจสอบว่ามีการป้อนรหัสผ่านใหม่หรือไม่
            if (!empty($_POST['Password'])) {
                $sql = "UPDATE employee 
                        SET Employee_name = :Employee_name, Phonenumber = :Phonenumber, 
                            Department_name = :Department_name, Salary = :Salary, 
                            Username = :Username, Password = :Password, User_level = :User_level 
                        WHERE Employee_ID = :employee_id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':Password', $_POST['Password']); // ไม่เข้ารหัส
            } else {
                $sql = "UPDATE employee 
                        SET Employee_name = :Employee_name, Phonenumber = :Phonenumber, 
                            Department_name = :Department_name, Salary = :Salary, 
                            Username = :Username, User_level = :User_level 
                        WHERE Employee_ID = :employee_id";
                $stmt = $conn->prepare($sql);
            }

            $stmt->bindParam(':Employee_name', $_POST['Employee_name']);
            $stmt->bindParam(':Phonenumber', $_POST['Phonenumber']);
            $stmt->bindParam(':Department_name', $_POST['Department_name']);
            $stmt->bindParam(':Salary', $_POST['Salary']);
            $stmt->bindParam(':Username', $_POST['Username']);
            $stmt->bindParam(':User_level', $_POST['User_level']);
            $stmt->bindParam(':employee_id', $_POST['employee_id']);
            $stmt->execute();
            echo "อัปเดตข้อมูลสำเร็จ!";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // ตรวจสอบการลบพนักงาน
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_employee_id'])) {
        try {
            $sql = "DELETE FROM employee WHERE Employee_ID = :employee_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':employee_id', $_POST['delete_employee_id']);
            $stmt->execute();
            echo "ลบพนักงานสำเร็จ!";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // ดึงข้อมูลพนักงานทั้งหมด
    try {
        $sql = "SELECT Employee_ID, Employee_name, Phonenumber, Department_name, Salary, Username, User_level FROM employee";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            echo "<div class='employee-grid'>"; // เริ่มต้นกริด
            foreach ($result as $row) {
                echo "<div class='employee'>";
                echo "<h3>" . htmlspecialchars($row["Employee_name"]) . "</h3>";
                echo "<p>เบอร์โทรศัพท์: " . htmlspecialchars($row["Phonenumber"]) . "</p>";
                echo "<p>แผนก: " . htmlspecialchars($row["Department_name"]) . "</p>";
                echo "<p>เงินเดือน: " . htmlspecialchars($row["Salary"]) . " บาท</p>";
                echo "<p>ระดับผู้ใช้: " . htmlspecialchars($row["User_level"]) . "</p>";
                echo "<form action='' method='post' style='display:inline;'>";
                echo "<input type='hidden' name='delete_employee_id' value='" . htmlspecialchars($row["Employee_ID"]) . "'>";
                echo "<button type='submit'>ลบพนักงาน</button>";
                echo "</form>";
                
                echo "<button onclick='toggleEditForm(" . htmlspecialchars($row["Employee_ID"]) . ")'>แก้ไขพนักงาน</button>";

                echo "<div id='edit-form-" . htmlspecialchars($row["Employee_ID"]) . "' class='employee-form'>";
                echo "<form action='' method='POST'>";
                echo "<input type='hidden' name='employee_id' value='" . htmlspecialchars($row["Employee_ID"]) . "'>";
                echo "<label for='Employee_name'>ชื่อพนักงาน:</label>";
                echo "<input type='text' name='Employee_name' value='" . htmlspecialchars($row["Employee_name"]) . "'><br>";
                echo "<label for='Phonenumber'>เบอร์โทรศัพท์:</label>";
                echo "<input type='text' name='Phonenumber' value='" . htmlspecialchars($row["Phonenumber"]) . "'><br>";
                echo "<label for='Department_name'>แผนก:</label>";
                echo "<input type='text' name='Department_name' value='" . htmlspecialchars($row["Department_name"]) . "'><br>";
                echo "<label for='Salary'>เงินเดือน:</label>";
                echo "<input type='number' name='Salary' value='" . htmlspecialchars($row["Salary"]) . "'><br>";
                echo "<label for='Username'>Username:</label>";
                echo "<input type='text' name='Username' value='" . htmlspecialchars($row["Username"]) . "'><br>";

                // ตรวจสอบการกรอกรหัสผ่าน
                echo "<label for='Password'>Password:</label>";
                echo "<input type='password' name='Password' placeholder='กรอกรหัสผ่านใหม่หากต้องการเปลี่ยน'><br>";

                echo "<label for='User_level'>ระดับผู้ใช้:</label>";
                echo "<select id='User_level' name='User_level' required>";
                echo "<option value='manager'" . ($row["User_level"] == 'manager' ? 'selected' : '') . ">manager</option>";
                echo "<option value='employee'" . ($row["User_level"] == 'employee' ? 'selected' : '') . ">employee</option>";
                echo "</select><br>";
                echo "<button type='submit'>บันทึกการเปลี่ยนแปลง</button>";
                echo "</form>";
                echo "</div>";

                echo "</div>";
            }
            echo "</div>"; // ปิดกริด
        } else {
            echo "ไม่มีพนักงาน";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>

    <!-- ฟอร์มเพิ่มพนักงานใหม่ -->
    <div class="add-employee-form">
        <h3>เพิ่มพนักงานใหม่</h3>
        <form action="" method="post">
            <input type="hidden" name="action" value="add_employee">
            <label for="Employee_name">ชื่อพนักงาน:</label>
            <input type="text" id="Employee_name" name="Employee_name" required><br>
            <label for="Phonenumber">เบอร์โทรศัพท์:</label>
            <input type="text" id="Phonenumber" name="Phonenumber" required><br>
            <label for="Department_name">แผนก:</label>
            <input type="text" id="Department_name" name="Department_name" required><br>
            <label for="Salary">เงินเดือน:</label>
            <input type="number" id="Salary" name="Salary" required><br>
            <label for="Username">Username:</label>
            <input type="text" id="Username" name="Username" required><br>
            <label for="Password">Password:</label>
            <input type="password" id="Password" name="Password" required><br>
            <label for="User_level">ระดับผู้ใช้:</label>
            <select id="User_level" name="User_level" required>
                <option value="manager">manager</option>
                <option value="employee">employee</option>
            </select><br>
            <button type="submit">เพิ่มพนักงาน</button>
        </form>
    </div>
</body>
</html>
