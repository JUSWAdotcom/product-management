<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $supplier = trim($_POST['supplier']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, supplier, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdisi", $name, $category, $price, $stock, $supplier, $description);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Product added successfully!'); window.location.href=window.location.href;</script>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        /* Basic clean styling, similar to login */
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #eee;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        h1 {
            margin: 40px 0 20px;
            color: #00ff88;
            font-weight: bold;
        }
        form {
            background-color: #1c1c1c;
            padding: 20px;
            border: 1px solid #00ff88;
            border-radius: 8px;
            width: 350px;
            box-sizing: border-box;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #00ff88;
            border-radius: 5px;
            background-color: #121212;
            color: #eee;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #00ff88;
            box-shadow: 0 0 5px #00ff88;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #00ff88;
            border: none;
            border-radius: 5px;
            color: #121212;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #00cc6a;
        }
        table {
            width: 90%;
            max-width: 900px;
            margin: 30px auto 40px;
            border-collapse: collapse;
            background-color: #1c1c1c;
            border: 1px solid #00ff88;
            border-radius: 5px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #00ff88;
            color: #eee;
            font-size: 14px;
        }
        th {
            background-color: #00ff88;
            color: #121212;
            font-weight: bold;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #004d22;
        }
    </style>
</head>
<body>
    <h1>Product List</h1>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Product Name" required>
        <select name="category" required>
            <option value="" disabled selected>Select Category</option>
            <option value="Electronics">Electronics</option>
            <option value="Gadgets">Gadgets</option>
            <option value="Appliances">Appliances</option>
            <option value="Clothing">Clothing</option>
        </select>
        <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>
        <input type="number" name="stock" placeholder="Stock" min="0" required>
        <input type="text" name="supplier" placeholder="Supplier" required>
        <textarea name="description" placeholder="Description" rows="3" required></textarea>
        <button type="submit">Add Product</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Supplier</th>
            <th>Description</th>
            <th>Created At</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM products ORDER BY id ASC");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['id']) . "</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['category']) . "</td>
                        <td>" . htmlspecialchars($row['price']) . "</td>
                        <td>" . htmlspecialchars($row['stock']) . "</td>
                        <td>" . htmlspecialchars($row['supplier']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                        <td>" . htmlspecialchars($row['created_at']) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No products found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
