<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyBUY - Premium Online Shopping</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../EB/styling/style.css">
    <link rel="stylesheet" href="../EB/styling/footerstyle.css">
    <link rel="stylesheet" href="../EB/styling/headerstyle.css">    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
   <?php include '../EB/common/header.php'; ?>
   <?php
include '../EB/common/connection.php';

$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

if ($category_id > 0) {
    $stmt = $connection->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $conn->query("SELECT * FROM products");

}
?>

    <!-- Banner -->
    <div class="banner">
        <div class="banner-content">
            <h1>Summer Sale: Up to 50% Off!</h1>
            <p>Discover our exclusive collection of summer essentials. Limited time offer on selected items.</p>
            <button class="banner-btn">SHOP NOW <i class="fas fa-arrow-right"></i></button>
        </div>
        <div class="banner-image">
            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=600" alt="Summer Collection">
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <button class="sidebar-toggle" id="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <h3><i class="fas fa-list"></i> Categories</h3>
            <ul class="categories">
                <li class="category-item<?= $category_id == 0 ? ' active' : '' ?>" data-category="0">
                    <i class="fas fa-th"></i> All Products
                </li>
                <li class="category-item<?= $category_id == 1 ? ' active' : '' ?>" data-category="1">
                    <i class="fas fa-laptop"></i> Electronics
                </li>
                <li class="category-item<?= $category_id == 2 ? ' active' : '' ?>" data-category="2">
                    <i class="fas fa-tshirt"></i> 
                    Clothing
                </li>
               <li class="category-item<?= $category_id == 3 ? ' active' : '' ?>" data-category="3">
                    <i class="fas fa-home"></i>
                    Home & Kitchen
                </li>
                <li class="category-item<?= $category_id == 4 ? ' active' : '' ?>" data-category="4">
                    <i class="fas fa-dumbbell"></i>
                    Fitness
                </li>
                <li class="category-item" data-category="accessories">
                    <i class="fas fa-gem"></i>
                    Accessories
                </li>
                <li class="category-item" data-category="books">
                    <i class="fas fa-book"></i>
                    Books
                </li>
                <li class="category-item" data-category="beauty">
                    <i class="fas fa-spa"></i>
                    Beauty
                </li>
            </ul>
        </aside>

        <!-- Product Grid -->
        <main class="content">
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            
            <div class="products-grid" id="products-grid">
                <?php while($row = $products->fetch_assoc()): ?>
                    <div class="product-card" data-category="<?= htmlspecialchars($row['category_id']) ?>">
                        <?php if($row['featured']): ?>
                            <span class="product-badge">FEATURED</span>
                        <?php endif; ?>
<div class="product-image">
    <?php
        $imgWebPath = 'images/' . htmlspecialchars($row['image_path']);
        $imgServerPath = $_SERVER['DOCUMENT_ROOT'] . '/EB/' . $imgWebPath;
        if (!empty($row['image_path']) && file_exists($imgServerPath)) {
    ?>
        <img src="<?= $imgWebPath ?>" alt="<?= htmlspecialchars($row['name']) ?>">
    <?php } else { ?>
        <img src="images/no-image.png" alt="No Image">
    <?php } ?>
</div>

                        <div class="product-info">
                            <span class="product-category"><?= htmlspecialchars($row['category_id']) ?></span>
                            <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                            <p class="product-description"><?= htmlspecialchars($row['description']) ?></p>
                            <div class="product-bottom">
                                <div class="product-price">RS.<?= htmlspecialchars($row['price']) ?></div>
                                <form method="post" action="pages/cart.php" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                    <button type="button" class="add-to-cart" data-id="<?= $row['id'] ?>">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

    <!-- Cart Preview -->
   <div class="cart-preview" id="cart-preview">
        <div class="cart-header">
            <h2>Your Shopping Cart</h2>
            <button class="close-cart" id="close-cart">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cart-items">
            <!-- Cart items will be loaded here -->
        </div>
        <div class="cart-total" id="cart-total-price">
            Total: 
        </div>
        <button class="checkout-btn">
            <i class="fas fa-lock"></i>
            Proceed to Checkout
        </button>
    </div>

     <?php include '../EB/common/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const isLoggedIn = <?php echo isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] ? 'true' : 'false'; ?>;
        $(document).ready(function() {
            // Toggle sidebar on mobile
            $('#sidebar-toggle').click(function() {
                $('#sidebar').toggleClass('active');
                $(this).html($('#sidebar').hasClass('active') ? 
                    '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>');
            });
            
            // Toggle cart preview
            $('#cart-icon').click(function() {
                $('#cart-preview').addClass('active');
                updateCartTotal();
                $('body').css('overflow', 'hidden');
            });
            
            $('#close-cart').click(function() {
                $('#cart-preview').removeClass('active');
                $('body').css('overflow', 'auto');
            });
            
            // Close cart when clicking outside
            $(document).mouseup(function(e) {
                if (!$('#cart-preview').is(e.target) && 
                    $('#cart-preview').has(e.target).length === 0 &&
                    !$('#cart-icon').is(e.target)) {
                    $('#cart-preview').removeClass('active');
                    $('body').css('overflow', 'auto');
                }
            });
            
            // Category filtering (no anchor tags, pure JS/jQuery)
            $('.category-item').click(function() {
                $('.category-item').removeClass('active');
                $(this).addClass('active');

                const category = $(this).data('category');

                if (category == 0) {
                    $('.product-card').show();
                } else {
                    $('.product-card').each(function() {
                        if ($(this).data('category') == category) {
                            $(this).show();
                        } else {
                            $(this).hide();
                        }
                    });
                }

                // On mobile, close sidebar after selecting category
                if ($(window).width() < 992) {
                    $('#sidebar').removeClass('active');
                    $('#sidebar-toggle').html('<i class="fas fa-bars"></i>');
                }
            });
            
            // Live search
            $('#search-input').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                
                
                if (searchTerm.length === 0) {
                    $('.product-card').show();
                    return;
                }
                
                $('.product-card').each(function() {
                    const productName = $(this).find('.product-name').text().toLowerCase();
                    const productDesc = $(this).find('.product-description').text().toLowerCase();
                    const productCategory = $(this).find('.product-category').text().toLowerCase();
                    
                    if (productName.includes(searchTerm)) {
                        $(this).show();
                    } else if (productDesc.includes(searchTerm)) {
                        $(this).show();
                    } else if (productCategory.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
            
            // Add to cart animation
            $('.add-to-cart').click(function() {
                const button = $(this);
                const productId = button.data('id');
                $.ajax({
                    url: 'pages/cart.php',
                    type: 'POST',
                    data: { product_id: productId, ajax: 1 },
                    success: function(response) {
                        // Animate button
                        button.html('<i class="fas fa-check"></i>');
                        button.css('background', 'var(--success)');
                        setTimeout(() => {
                            button.html('<i class="fas fa-plus"></i>');
                            button.css('background', 'var(--primary)');
                        }, 2000);

                        // Update cart count badge
                        $.get('pages/cart.php', { get_cart_count: 1 }, function(count) {
                            $('.cart-count').text(count > 0 ? count : '');
                        });
                    }
                });
            });
            
            // Update cart total
            function updateCartTotal() {
                let total = 0;
                
                $('.cart-item').each(function() {
                    const price = parseFloat($(this).find('.cart-item-price').text().replace('$', ''));
                    const quantity = parseInt($(this).find('.quantity-input').val());
                    total += price * quantity;
                });
                
                $('#cart-total-price').text('$' + total.toFixed(2));
            }
            
            // Quantity adjustments
            $(document).on('click', '.quantity-btn.plus', function() {
                const input = $(this).siblings('.quantity-input');
                input.val(parseInt(input.val()) + 1);
                updateCartItem($(this).closest('.cart-item'));
            });
            
            $(document).on('click', '.quantity-btn.minus', function() {
                const input = $(this).siblings('.quantity-input');
                if (parseInt(input.val()) > 1) {
                    input.val(parseInt(input.val()) - 1);
                    updateCartItem($(this).closest('.cart-item'));
                }
            });
            
            $(document).on('change', '.quantity-input', function() {
                if (parseInt($(this).val()) < 1) $(this).val(1);
                updateCartItem($(this).closest('.cart-item'));
            });
            
            // Remove item
            $(document).on('click', '.remove-item', function() {
                const cartItem = $(this).closest('.cart-item');
                const cartCount = $('.cart-count');
                const currentCount = parseInt(cartCount.text());
                
                // Animate removal
                cartItem.animate({
                    opacity: 0,
                    height: 0,
                    padding: 0,
                    margin: 0
                }, 400, function() {
                    cartItem.remove();
                    updateCartTotal();
                    
                    // Update cart count
                    cartCount.text(currentCount - 1);
                    
                    // If cart is empty, show message
                    if ($('.cart-item').length === 0) {
                        $('#cart-items').html('<p style="text-align: center; padding: 2rem;">Your cart is empty</p>');
                    }
                });
            });
            
            // Update cart item
            function updateCartItem(cartItem) {
                // In a real app, you would send an AJAX request here
                updateCartTotal();
            }
            
            // Floating animation for banner image
            setInterval(() => {
                $('.banner-image').css('animation', 'none');
                setTimeout(() => {
                    $('.banner-image').css('animation', 'float 6s ease-in-out infinite');
                }, 10);
            }, 6000);
        });
        
        $('.user-btn').click(function(e) {
            if (!isLoggedIn) {
                e.preventDefault();
                window.location.href = "pages/login.php";
            }
        });
        
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
 
</body>

</html>