<?php

include '../common/connection.php';
// Add product functionality
if (
    isset($_POST["action"]) && $_POST["action"] == "addProduct"
) {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];

    $category_id = $_POST["category_id"];
    $stock = $_POST["stock"];
    $featured = $_POST["featured"];
    $image_path = $_FILES["image_path"]["name"];
   

    if (empty($name) || empty($description) || empty($price) || empty($category_id) || empty($stock) || empty($featured) || empty($image_path)) {
        echo "All fields are required";
        exit;
    }

    // Handle image upload
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($image_path);
    if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, stock, featured, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiiis", $name, $description, $price, $category_id, $stock, $featured, $target_file);
        if ($stmt->execute()) {
            echo "Product added successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Failed to upload image.";
    }
    exit;
}
// Delete product functionality
if (isset($_GET["action"]) && $_GET["action"] == "delete" ) {
    $id = $_GET["id"];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "Product deleted successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    exit;
}
// Update product functionality
if (isset($_POST["action"]) && $_POST["action"] == "updateProduct") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $category_id = $_POST["category_id"];
    $stock = $_POST["stock"];
    $featured = $_POST["featured"];
    $image_path = "";

    // Handle image upload if a new image is provided
    if (isset($_FILES["image_path"]) && $_FILES["image_path"]["name"] != "") {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image_path"]["name"]);
        if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        } else {
            echo "Failed to upload image.";
            exit;
        }
    } else {
        // Keep old image if not updated
        $stmt = $connection->prepare("SELECT image_path FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($image_path);
        $stmt->fetch();
        $stmt->close();
    }

    $stmt = $connection->prepare("UPDATE products SET name=?, description=?, price=?, category_id=?, stock=?, featured=?, image_path=? WHERE id=?");
    $stmt->bind_param("ssdiiisi", $name, $description, $price, $category_id, $stock, $featured, $image_path, $id);
    if ($stmt->execute()) {
        echo "Product updated successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    exit;
}
?>
