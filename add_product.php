<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $supplier = $_POST['supplier'];
    $description = $_POST['description'];

    $sql = "INSERT INTO products (name, category, price, stock, supplier, description)
            VALUES ('$name', '$category', '$price', '$stock', '$supplier', '$description')";

    if ($conn->query($sql) === TRUE) {
        $id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM products WHERE id = $id");
        $row = $result->fetch_assoc();

        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['category']}</td>
                <td>{$row['price']}</td>
                <td>{$row['stock']}</td>
                <td>{$row['supplier']}</td>
                <td>{$row['description']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>