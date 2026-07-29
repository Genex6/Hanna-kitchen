<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/cart.php';

// Handle adding items to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $item_name = $_POST['item_name'];
    $item_price = floatval($_POST['item_price']);
    
    // Add to cart
    $added = addToCart($item_name, $item_price);
    
    if ($added) {
        $_SESSION['success_message'] = "$item_name added to cart!";
    }
    
    header('Location: menu.php');
    exit;
}

// Menu items data
$menu_items = [
    'mains' => [
        [
            'name' => 'Jollof Rice',
            'description' => 'Traditional West African one-pot rice dish with tomatoes, peppers, and spices.',
            'price' => 12.99,
            'image' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'name' => 'Chicken Tagine',
            'description' => 'North African slow-cooked stew with chicken, olives, and preserved lemons.',
            'price' => 16.99,
            'image' => 'https://images.unsplash.com/photo-1563379091339-03246963d96f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ]
    ],
    'soups' => [
        [
            'name' => 'Egusi Soup',
            'description' => 'Nigerian soup made with melon seeds, leafy vegetables, and assorted meat.',
            'price' => 14.99,
            'image' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ]
    ],
    'desserts' => [
        [
            'name' => 'Chocolate Cake',
            'description' => 'Rich, moist chocolate cake with creamy frosting.',
            'price' => 6.99,
            'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ]
    ],
    'pastries' => [
        [
            'name' => 'Small Chops Platter',
            'description' => 'Assorted West African pastries including spring rolls, samosas, and puff puff.',
            'price' => 10.99,
            'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hanna's Menu - African Cuisine</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <!-- Menu Page -->
    <div class="menu-page active">
        <div class="menu-header">
            <h1>Hanna's Menu</h1>
            <div class="header-right">
                <button class="cart-btn">Cart (<?php echo count($_SESSION['cart']); ?>)</button>
                <a href="index.php" class="close-menu">✕</a>
            </div>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="cart-notification active">
                <div class="notification-icon">✓</div>
                <div class="notification-content">
                    <div class="notification-title"><?php echo $_SESSION['success_message']; ?></div>
                </div>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <div class="menu-categories">
            <button class="category-btn active" data-category="all">All</button>
            <button class="category-btn" data-category="mains">Main Dishes</button>
            <button class="category-btn" data-category="soups">Soups & Stews</button>
            <button class="category-btn" data-category="pastries">Pastries</button>
            <button class="category-btn" data-category="desserts">Desserts</button>
        </div>

        <div class="menu-items">
            <?php foreach ($menu_items as $category => $items): ?>
                <?php foreach ($items as $item): ?>
                    <div class="menu-item" data-category="<?php echo $category; ?>">
                        <div class="item-image" style="background-image: url('<?php echo $item['image']; ?>');"></div>
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="item-price">
                                <span class="price">$<?php echo number_format($item['price'], 2); ?></span>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="add_to_cart" value="1">
                                    <input type="hidden" name="item_name" value="<?php echo $item['name']; ?>">
                                    <input type="hidden" name="item_price" value="<?php echo $item['price']; ?>">
                                    <button type="submit" class="add-to-cart">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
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

    <script src="assets/js/main.js"></script>
</body>
</html>