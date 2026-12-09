<!DOCTYPE html>
<html>
<head>
    <title>Online Feedback Form</title>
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
        input[type="text"], input[type="email"], select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .rating-group {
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
        .summary-box {
            background: #eef6ff;
            padding: 15px;
            border-left: 4px solid #007BFF;
            margin-top: 20px;
        }
        .summary-box p {
            margin: 8px 0;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Online Feedback Form</h2>
    <form method="POST" action="">
        <label>User Name:</label>
        <input type="text" name="username">

        <label>Email ID:</label>
        <input type="email" name="email">

        <label>Course Name:</label>
        <select name="course">
            <option value="">-- Select Course --</option>
            <option value="Web Development">Web Development</option>
            <option value="Database Management">Database Management</option>
            <option value="Data Structures">Data Structures</option>
            <option value="Computer Networks">Computer Networks</option>
        </select>

        <label>Rating (1 - 5):</label>
        <div class="rating-group">
            <input type="radio" name="rating" value="1"> 1
            <input type="radio" name="rating" value="2"> 2
            <input type="radio" name="rating" value="3"> 3
            <input type="radio" name="rating" value="4"> 4
            <input type="radio" name="rating" value="5"> 5
        </div>

        <label>Comments:</label>
        <textarea name="comments" rows="4"></textarea>

        <input type="submit" name="submit" value="Submit Feedback">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $course = $_POST['course'];
        $rating = isset($_POST['rating']) ? $_POST['rating'] : "";
        $comments = trim($_POST['comments']);

        if (empty($username) || empty($email) || empty($course) || empty($rating) || empty($comments)) {
            echo "<div class='error'>All fields are required. Please complete the form.</div>";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<div class='error'>Please enter a valid Email ID.</div>";
        } else {
            echo "<h2>Feedback Summary</h2>";
            echo "<div class='summary-box'>";
            echo "<p><strong>User Name:</strong> " . htmlspecialchars($username) . "</p>";
            echo "<p><strong>Email ID:</strong> " . htmlspecialchars($email) . "</p>";
            echo "<p><strong>Course Name:</strong> " . htmlspecialchars($course) . "</p>";
            echo "<p><strong>Rating:</strong> " . htmlspecialchars($rating) . " / 5</p>";
            echo "<p><strong>Comments:</strong> " . htmlspecialchars($comments) . "</p>";
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>