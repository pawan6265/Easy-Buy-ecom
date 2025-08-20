<?php
include("../common/connection.php");
include("../common/functions.php");
include("../common/includes.php");

$sqlGETData = "SELECT * from products";
$userResults = $conn->query($sqlGETData);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
    <!-- <link rel="stylesheet" href="./style/viewstyle.css">
    <link rel="stylesheet" href="./style/headerstyle.css"> -->
    <link rel="stylesheet" href="../styling/viewstyle.css">
</head>
<body>

<table>
        <thead>
            <tr>
                <th>ID</th>     
                <th>Product Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Features</th>
                <th>Image</th>
                
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $userResults->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td>" . $row['stock'] . "</td>";
                echo "<td>" . $row['featured'] . "</td>";
                echo "<td><img src='" . $row['image_path'] . "' alt='Product Image' style='width: 50px; height: 50px;'></td>";
                echo "<td><button onclick='deleteproducts(" . $row['id'] . ")'>delete</button></td>";
                echo "<td><button onclick='updateproducts(" . $row['id'] . ")'>update</button></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <script>
        // jquery Delete GET
        deleteproducts = (id) => {
            $.ajax({
                url: "http://localhost/EB/common/functions.php?id=" + id + "&action=delete",
                type: "GET",
                success: function(result) {
                    console.log(result);
                    alert(result);
                    window.location.href = "http://localhost/EB/adminpages/view_product.php"; // Redirect to the view products page
                }
            });
        }
        updateproducts = (id) => {
            // Redirect to the correct update page in your EB project
            window.location.href = "http://localhost/EB/adminpages/update_product.php?id=" + id;
        }
    </script>
        
</body>

</html>
