<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/cart.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hanna's Kitchen - African Cuisine</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <!-- Slideshow Background -->
    <div class="slideshow-container">
        <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1586190848861-99aa4a171e90?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            <div class="slide-caption">Jollof Rice - A West African Classic</div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            <div class="slide-caption">Egusi Soup - Traditional Nigerian Dish</div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            <div class="slide-caption">Cakes - Mouthwateringly Soft and Delicious</div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1563379091339-03246963d96f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            <div class="slide-caption">Tagine - North African Slow-Cooked Stew</div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
            <div class="slide-caption">Small Chops - Variety of West African Spiced Pastries</div>
        </div>
        <div class="overlay"></div>
    </div>

    <!-- Slideshow Controls -->
    <div class="slideshow-controls">
        <div class="slide-dots">
            <div class="dot active" data-index="0"></div>
            <div class="dot" data-index="1"></div>
            <div class="dot" data-index="2"></div>
            <div class="dot" data-index="3"></div>
            <div class="dot" data-index="4"></div>
        </div>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="logo">
            <h1>Hanna's Food & Confectionery</h1>
        </div>
        <div class="header-right">
            <button class="cart-btn">Cart (<?php echo count($_SESSION['cart']); ?>)</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Welcome to Hanna's Kitchen</h2>
        <p>
            Experience the rich and diverse flavors of authentic African cuisine.
            Our recipes have been passed down through generations, prepared with
            love and the freshest ingredients.
        </p>
        <a href="menu.php" class="cta-button">Explore Our Menu</a>
    </div>

    <!-- Cart Modal -->
    <div class="cart-modal">
        <div class="cart-header">
            <h2>Your Cart</h2>
            <button class="close-cart">✕</button>
        </div>
        <div class="cart-items">
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">Your cart is empty</div>
            <?php else: ?>
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $index => $item): 
                    $itemTotal = $item['price'] * $item['quantity'];
                    $total += $itemTotal;
                ?>
                    <div class="cart-item">
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>$<?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <div class="item-quantity">
                            <form method="POST" action="includes/cart.php" style="display: inline;">
                                <input type="hidden" name="action" value="decrease">
                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                <button type="submit" class="quantity-btn minus">-</button>
                            </form>
                            <span><?php echo $item['quantity']; ?></span>
                            <form method="POST" action="includes/cart.php" style="display: inline;">
                                <input type="hidden" name="action" value="increase">
                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                <button type="submit" class="quantity-btn plus">+</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="cart-total">
            <span>Total:</span>
            <span>$<?php echo number_format($total, 2); ?></span>
        </div>
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        <button class="whatsapp-checkout-btn">
            <span class="whatsapp-icon">📱</span> Order via WhatsApp
        </button>
    </div>

    <!-- Cart Notification -->
    <div class="cart-notification">
        <div class="notification-icon">✓</div>
        <div class="notification-content">
            <div class="notification-title">Item Added to Cart!</div>
            <div class="notification-message">
                Your item has been successfully added to your shopping cart.
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>