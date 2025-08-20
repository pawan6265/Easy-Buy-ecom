<?php

include("../common/connection.php");

session_start();

error_reporting(E_ALL);
ini_set('view_product_error', 1);

$query = "SELECT * FROM contact";
$data = mysqli_query($conn, $query);

// Check the number of rows returned
$row_count = mysqli_num_rows($data);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./styling/headerstyle.css">
    <link rel="stylesheet" href="../styling/footerstyle.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .update {
            background-color: green;
            color: white;
            height: 30px;
            width: 80px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .delete {
            background-color: red;
            color: white;
            height: 30px;
            width: 80px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-left: 5px;
        }
        table {
            border: 2px solid black;
            border-collapse: collapse;
        }
        th {
            background-color: skyblue;
            padding: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
   <?php
   include "../common/header.php";

   // Use the correct condition to check if rows exist
   if ($row_count > 0) {
       echo "<h2 align='center'><mark>Displaying Contact Details</mark></h2>";
   ?>
    <div class="card-body">
        <div style="text-align: center;">
            <table border='1' cellspacing='7' width='100%'>
                <tr width='100%'>
                    <th width='3%'>ID</th>
                    <th width='20%'>Name</th>
                    <th width='13%'>Email</th>
                    <th width='10%'>Phone number</th>
                    <th width='20%'>message</th>
                    <th width='9%'>Last update</th>
                   
                    <th width='15%'>Status</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($data)) {
            
                  echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['message'] . "</td>";
                    echo "<td>" . $row['lastupdate'] . "</td>";
echo "<td><a href='update_product.php?id=" . $row['id'] . "'><button class='update'>Update</button></a></td>";
echo "<td><button class=delete onclick='deleteProduct(" . $row['id'] . ")'>delete</button></td>";
// echo "<td><a href='delete_product.php?id=" . $row['id'] . "'><button class='delete'>Delete</button></td>";

                }
                ?>
                <?php
                ?>
            </table>
        </div>
    </div>
    <?php
   } else {
       echo "<h2 align='center'><mark>No Products Found</mark></h2>";
   }
   ?>
<?php

?>

<script>

        function deleteProduct(id) {
            if (confirm("Are you sure you want to delete this product?")) {
                console.log(id);
                $.ajax({
                    url: "../common/functions.php?id=" + id + "&action=delete",
                    type: "GET",
                    success: function(result) {
                        console.log(result);
                        alert(result);
                        location.reload();
                    }
                });
            }
        }

        
    
</script>

<!-- 
<script>
    function deleteProduct(id) {
        if (confirm("Are you sure you want to delete this product?")) {
            $.ajax({
                url: "../common/functions.php?id=" + id + "&action=delete", // Corrected URL
                type: "GET",
                success: function(result) {
                    console.log(result);
                    alert(result);
                    location.reload(); // Reload the page to reflect changes
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + error);
                    alert("Failed to delete product. Please try again.");
                }
            });
        }
    }
</script> -->
</body>
</html>