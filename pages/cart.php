<!-- <?php

session_start();
include '../common/connection.php';

// Initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Handle AJAX actions
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $pid = intval($_POST['product_id']);
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid] += $qty;
    } else {
        $_SESSION['cart'][$pid] = $qty;
    }
    echo array_sum($_SESSION['cart']); // return cart count
    exit;
}

if ($action === 'remove') {
    $pid = intval($_POST['product_id']);
    unset($_SESSION['cart'][$pid]);
    echo array_sum($_SESSION['cart']);
    exit;
}

if ($action === 'update') {
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity']));
    $_SESSION['cart'][$pid] = $qty;
    echo array_sum($_SESSION['cart']);
    exit;
}

if ($action === 'fetch') {
    $cart = $_SESSION['cart'];
    $products = [];
    $total = 0;
    if ($cart) {
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
        while ($row = $result->fetch_assoc()) {
            $row['quantity'] = $cart[$row['id']];
            $row['subtotal'] = $row['quantity'] * $row['price'];
            $products[] = $row;
            $total += $row['subtotal'];
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['products' => $products, 'total' => $total]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link rel="stylesheet" href="../styling/style.css">
</head>
<body>
    <h1>Your Shopping Cart</h1>
    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php foreach ($cart as $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><img src="../images/<?= htmlspecialchars($item['image']) ?>" width="60"></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td>Rs.<?= htmlspecialchars($item['price']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>Rs.<?= $subtotal ?></td>
                <td>
                    <a href="cart.php?remove=<?= $item['id'] ?>" onclick="return confirm('Remove item?')">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" align="right"><strong>Total:</strong></td>
                <td colspan="2"><strong>Rs.<?= $total ?></strong></td>
            </tr>
        </table>
        <a href="../index.php">Continue Shopping</a>
    <?php endif; ?>
</body>
</body>
</html> -->