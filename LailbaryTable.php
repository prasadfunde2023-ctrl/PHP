<?php
// 1. Database Connection
$conn = mysqli_connect("localhost", "root", "", "db_assi");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Fetch Data from 'books' table
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        table {
            width: 60%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Library Books</h2>

    <table>
        <tr>
            <th>Book ID</th>
            <th>Book Name</th>
            <th>Author Name</th>
            <th>Price</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['Book_ID'] . "</td>";
                echo "<td>" . $row['Book_Name'] . "</td>";
                echo "<td>" . $row['Author_Name'] . "</td>";
                echo "<td>" . $row['Price'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No records found</td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>

</body>
</html>