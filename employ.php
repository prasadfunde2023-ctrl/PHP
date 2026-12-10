<?php
// Database connection settings
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "companydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle form submission to insert a new employee record
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emp_name   = trim($_POST["employee_name"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $salary     = trim($_POST["salary"] ?? "");

    if ($emp_name !== "" && $department !== "" && $salary !== "") {
        // NULL triggers AUTO_INCREMENT for column 1 (Employee ID)
        $stmt = $conn->prepare("INSERT INTO employ VALUES (NULL, ?, ?, ?)");
        $salary_val = (int)$salary;
        $stmt->bind_param("ssi", $emp_name, $department, $salary_val);

        if ($stmt->execute()) {
            $message = "<p class='success'>Employee record added successfully!</p>";
        } else {
            $message = "<p class='error'>Error saving record: " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>Please fill in all fields.</p>";
    }
}

// Fetch all records from the 'employ' table
$sql = "SELECT * FROM employ";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f6f8;
        }
        h2 {
            color: #2c3e50;
        }
        .form-box {
            background-color: #ffffff;
            padding: 20px;
            width: 400px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #1a252f;
        }
        .success {
            color: #155724;
            background-color: #d4edda;
            padding: 10px;
            border-radius: 4px;
            width: 400px;
        }
        .error {
            color: #721c24;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 4px;
            width: 400px;
        }
        table {
            width: 70%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #dddddd;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: #ffffff;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <h2>Add New Employee</h2>

    <?php echo $message; ?>

    <div class="form-box">
        <form method="POST" action="">
            <div class="form-group">
                <label for="employee_name">Employee Name</label>
                <input type="text" id="employee_name" name="employee_name"  required>
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" id="department" name="department"  required>
            </div>
            <div class="form-group">
                <label for="salary">Salary</label>
                <input type="number" id="salary" name="salary" required>
            </div>
            <button type="submit">Save Employee</button>
        </form>
    </div>

    <h2>Employee Details</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_row()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row[0]); ?></td>
                        <td><?php echo htmlspecialchars($row[1]); ?></td>
                        <td><?php echo htmlspecialchars($row[2]); ?></td>
                        <td><?php echo htmlspecialchars($row[3]); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No records found yet. Use the form above to add your first employee.</p>
    <?php endif; ?>

    <?php $conn->close(); ?>

</body>
</html>