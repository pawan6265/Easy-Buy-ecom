<?php
include("../common/connection.php");
include("../common/includes.php");
include("../common/functions.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
    <link rel="stylesheet" href="../styling/adminstyle.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>Add Items</h1>
        <form id="uploadForm" enctype="multipart/form-data" method="post">
            <input type="hidden" name="action" value="addProduct">
            <div class="mb-3">
                <label for="item_name" class="form-label">Item Name</label>
                <input type="text" class="form-control" id="item_name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="item_description" class="form-label">Item Description</label>
                <input type="text" class="form-control" id="item_description" name="description" required>
            </div>
            <div class="mb-3">
                <label for="item_price" class="form-label">Price</label>
                <input type="number" class="form-control" id="item_price" name="price" required>
            </div>
            <div class="mb-3">
                <label for="item_category_id" class="form-label">Category ID</label>
                <input type="number" class="form-control" id="item_category_id" name="category_id" required>
            </div>
            <div class="mb-3">
                <label for="item_stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="item_stock" name="stock" required>
            </div>
            <div class="mb-3">
                <label for="item_featured" class="form-label">Featured</label>
                <input type="number" class="form-control" id="item_featured" name="featured" required>
            </div>
            <div class="mb-3">
                <label for="item_image" class="form-label">Item Image</label>
                <input type="file" class="form-control" id="item_image" name="image_path" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Item</button>
        </form>

        <div id="result"></div>

        <script>
            $(document).ready(function() {
                $("#uploadForm").on("submit", function(event) {
                    event.preventDefault();
                    var formData = new FormData(this);

                    $.ajax({
                        url: "../common/functions.php",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            $("#result").html(response);
                            // Optionally reset the form:
                            // $("#uploadForm")[0].reset();
                        }
                    });
                });
            });
        </script>
    </div>
</body>
</html>