<?php

include("../common/connection.php");
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../styling/update_product.css">
</head>
<body>
    <form id="updateProductForm" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="action" value="updateProduct">
        Name: <input type="text" name="name" value="<?php echo $product['name']; ?>"><br>
        Description: <input type="text" name="description" value="<?php echo $product['description']; ?>"><br>
        Price: <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>"><br>
        Category ID: <input type="number" name="category_id" value="<?php echo $product['category_id']; ?>"><br>
        Stock: <input type="number" name="stock" value="<?php echo $product['stock']; ?>"><br>
        Featured: <input type="number" name="featured" value="<?php echo $product['featured']; ?>"><br>
        Image: <input type="file" name="image_path"><br>
        <img src="<?php echo $product['image_path']; ?>" width="50"><br>
        <button type="submit">Update</button>
    </form>
    <script>
    $("#updateProductForm").submit(function(e){
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: "../common/functions.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(result){
                alert(result);
                window.location.href = "view_product.php";
            }
        });
    });
    </script>
</body>
</html>