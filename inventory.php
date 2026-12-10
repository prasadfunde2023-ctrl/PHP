<?php
// 1. DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "inventory_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. CREATE OPERATION (Add New Product)
if (isset($_POST['add'])) {
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO products (product_id, product_name, category, price, quantity) 
            VALUES ('$id', '$name', '$category', '$price', '$quantity')";
    mysqli_query($conn, $sql);
    header("Location: inventory.php");
    exit();
}

// 3. UPDATE OPERATION (Modify Price & Quantity)
if (isset($_POST['update'])) {
    $id = $_POST['product_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE products SET price = '$price', quantity = '$quantity' WHERE product_id = $id";
    mysqli_query($conn, $sql);
    header("Location: inventory.php");
    exit();
}

// 4. DELETE OPERATION (Remove Product by ID)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE product_id = $id");
    header("Location: inventory.php");
    exit();
}

// FETCH DATA FOR EDITING (When 'Edit' is clicked)
$edit_row = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id");
    $edit_row = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { background: #f4f4f4; padding: 20px; width: 350px; margin-bottom: 30px; }
        input { width: 95%; padding: 8px; margin: 5px 0 15px 0; }
        table { border-collapse: collapse; width: 85%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #333; color: white; }
    </style>
</head>
<body>

    <!-- SHOW UPDATE FORM IF EDITING, OTHERWISE SHOW ADD FORM -->
    <?php if ($edit_row): ?>
        <h2>Update Price & Quantity (ID: <?php echo $edit_row['product_id']; ?>)</h2>
        <form method="POST" action="inventory.php">
            <input type="hidden" name="product_id" value="<?php echo $edit_row['product_id']; ?>">

            <label>Product Name:</label>
            <input type="text" value="<?php echo $edit_row['product_name']; ?>" disabled>

            <label>New Price:</label>
            <input type="number" step="0.01" name="price" value="<?php echo $edit_row['price']; ?>" required>

            <label>New Quantity:</label>
            <input type="number" name="quantity" value="<?php echo $edit_row['quantity']; ?>" required>

            <button type="submit" name="update">Update Product</button>
            <a href="inventory.php">Cancel</a>
        </form>

    <?php else: ?>
        <h2>Add New Product</h2>
        <form method="POST" action="inventory.php">
            <label>Product ID:</label>
            <input type="number" name="product_id" required>

            <label>Product Name:</label>
            <input type="text" name="product_name" required>

            <label>Category:</label>
            <input type="text" name="category" required>

            <label>Price:</label>
            <input type="number" step="0.01" name="price" required>

            <label>Quantity:</label>
            <input type="number" name="quantity" required>

            <button type="submit" name="add">Add Product</button>
        </form>
    <?php endif; ?>

    <!-- 5. READ OPERATION (Display All Products) -->
    <h2>Available Products</h2>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['product_id']}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['quantity']}</td>
                        <td>
                            <a href='inventory.php?edit={$row['product_id']}'>Edit</a> | 
                            <a href='inventory.php?delete={$row['product_id']}' onclick='return confirm(\"Delete this product?\")'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No products found</td></tr>";
        }
        ?>
    </table>

</body>
</html>