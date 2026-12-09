<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 40px;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 5px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .radio-group {
            margin-top: 5px;
        }
        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-top: 15px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            background: #ffe6e6;
            padding: 10px;
            border-left: 4px solid red;
            margin-top: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Registration Form</h2>
    <form method="POST" action="">
        <label>Student Name:</label>
        <input type="text" name="name">

        <label>Roll Number:</label>
        <input type="text" name="roll_no">

        <label>Email ID:</label>
        <input type="email" name="email">

        <label>Department:</label>
        <select name="department">
            <option value="">-- Select Department --</option>
            <option value="Information Technology">Information Technology</option>
            <option value="Computer Engineering">Computer Engineering</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
        </select>

        <label>Gender:</label>
        <div class="radio-group">
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female"> Female
            <input type="radio" name="gender" value="Other"> Other
        </div>

        <input type="submit" name="submit" value="Register">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = trim($_POST['name']);
        $roll_no = trim($_POST['roll_no']);
        $email = trim($_POST['email']);
        $department = $_POST['department'];
        $gender = isset($_POST['gender']) ? $_POST['gender'] : "";

        if (empty($name) || empty($roll_no) || empty($email) || empty($department) || empty($gender)) {
            echo "<div class='error'>All fields are mandatory. Please fill out the entire form.</div>";
        } else {
            echo "<h2>Submitted Student Details</h2>";
            echo "<table>
                    <tr>
                        <th>Field</th>
                        <th>Details</th>
                    </tr>
                    <tr>
                        <td>Student Name</td>
                        <td>" . htmlspecialchars($name) . "</td>
                    </tr>
                    <tr>
                        <td>Roll Number</td>
                        <td>" . htmlspecialchars($roll_no) . "</td>
                    </tr>
                    <tr>
                        <td>Email ID</td>
                        <td>" . htmlspecialchars($email) . "</td>
                    </tr>
                    <tr>
                        <td>Department</td>
                        <td>" . htmlspecialchars($department) . "</td>
                    </tr>
                    <tr>
                        <td>Gender</td>
                        <td>" . htmlspecialchars($gender) . "</td>
                    </tr>
                  </table>";
        }
    }
    ?>
</div>

</body>
</html>