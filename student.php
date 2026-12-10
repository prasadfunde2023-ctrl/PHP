<?php
// 1. Database Connection
$conn = mysqli_connect("localhost", "root", "", "student");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";

// 2. CREATE (Insert Student)
if (isset($_POST['insert'])) {
    $rollno = $_POST['rollno'];
    $name = $_POST['name'];
    $dept = $_POST['department'];
    $email = $_POST['email'];

    $sql = "INSERT INTO studentinfo (Rollno, Name, Department, Email) VALUES ('$rollno', '$name', '$dept', '$email')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Student record added successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

// 3. UPDATE (Modify Department or Email using Roll Number)
if (isset($_POST['update'])) {
    $rollno = $_POST['rollno'];
    $dept = $_POST['department'];
    $email = $_POST['email'];

    if (!empty($dept) && !empty($email)) {
        $sql = "UPDATE studentinfo SET Department='$dept', Email='$email' WHERE Rollno='$rollno'";
    } elseif (!empty($dept)) {
        $sql = "UPDATE studentinfo SET Department='$dept' WHERE Rollno='$rollno'";
    } elseif (!empty($email)) {
        $sql = "UPDATE studentinfo SET Email='$email' WHERE Rollno='$rollno'";
    }

    if (isset($sql) && mysqli_query($conn, $sql)) {
        $msg = "Student record updated successfully!";
    } else {
        $msg = "Error updating record or no new fields entered.";
    }
}

// 4. DELETE (Remove Student using Roll Number)
if (isset($_POST['delete'])) {
    $rollno = $_POST['rollno'];

    $sql = "DELETE FROM studentinfo WHERE Rollno='$rollno'";
    if (mysqli_query($conn, $sql)) {
        $msg = "Student record deleted successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Record Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { border: 1px solid #ccc; padding: 15px; width: 320px; margin-bottom: 20px; }
        input { width: 95%; padding: 6px; margin: 5px 0 10px 0; }
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .msg { color: green; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Student Record Management System</h2>
    <?php if ($msg != "") echo "<p class='msg'>$msg</p>"; ?>

    <!-- CREATE FORM -->
    <form method="POST">
        <h3>1. Add New Student</h3>
        Roll Number: <input type="number" name="rollno" required>
        Name: <input type="text" name="name" required>
        Department: <input type="text" name="department" required>
        Email: <input type="email" name="email" required>
        <button type="submit" name="insert">Insert Record</button>
    </form>

    <!-- UPDATE FORM -->
    <form method="POST">
        <h3>2. Update Student Details</h3>
        Roll Number (to update): <input type="number" name="rollno" required>
        New Department (optional): <input type="text" name="department">
        New Email (optional): <input type="email" name="email">
        <button type="submit" name="update">Update Record</button>
    </form>

    <!-- DELETE FORM -->
    <form method="POST">
        <h3>3. Delete Student Record</h3>
        Roll Number (to delete): <input type="number" name="rollno" required>
        <button type="submit" name="delete">Delete Record</button>
    </form>

    <!-- READ (DISPLAY TABLE) -->
    <h3>4. All Student Records</h3>
    <table>
        <tr>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Department</th>
            <th>Email</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM studentinfo");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['Rollno']}</td>
                    <td>{$row['Name']}</td>
                    <td>{$row['Department']}</td>
                    <td>{$row['Email']}</td>
                  </tr>";
        }
        ?>
    </table>

</body>
</html>