<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/cart.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $instructions = $_POST['instructions'] ?? '';
    $payment_method = $_POST['payment_method'];
    
    // Validate required fields
    if (empty($name) || empty($phone) || empty($address)) {
        $_SESSION['error'] = "Please fill in all required fields.";
    } elseif (empty($_SESSION['cart'])) {
        $_SESSION['error'] = "Your cart is empty.";
    } else {
        // Process order (in a real application, you'd save to database)
        $order_id = uniqid('ORD-');
        $_SESSION['order_success'] = true;
        $_SESSION['order_id'] = $order_id;
        
        // Clear cart after successful order
        $_SESSION['cart'] = [];
        
        header('Location: checkout.php?success=1');
        exit;
    }
}

// Calculate total
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout - Hanna's Kitchen</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <!-- Checkout Page -->
    <div class="checkout-page active">
        <div class="checkout-header">
            <h1>Checkout</h1>
            <a href="menu.php" class="close-checkout">✕</a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="order-success">
                <h2>Order Placed Successfully!</h2>
                <p>Your order ID: <?php echo $_SESSION['order_id']; ?></p>
                <p>Thank you for your order. We'll contact you shortly.</p>
                <a href="menu.php" class="cta-button">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="checkout-content">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="checkout.php">
                    <div class="checkout-section">
                        <h2>Delivery Information</h2>
                        <div class="form-group">
                            <label for="full-name">Full Name *</label>
                            <input type="text" id="full-name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="address">Delivery Address *</label>
                            <textarea id="address" name="address" rows="3" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="instructions">Delivery Instructions (Optional)</label>
                            <textarea id="instructions" name="instructions" rows="2"><?php echo isset($_POST['instructions']) ? htmlspecialchars($_POST['instructions']) : ''; ?></textarea>
                        </div>
                    </div>

                    <div class="checkout-section">
                        <h2>Payment Method</h2>
                        <div class="form-group">
                            <label for="payment-method">Select Payment Method</label>
                            <select id="payment-method" name="payment_method" required>
                                <option value="cash" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'cash') ? 'selected' : ''; ?>>Cash on Delivery</option>
                                <option value="card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'card') ? 'selected' : ''; ?>>Credit/Debit Card</option>
                                <option value="transfer" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="checkout-section order-summary">
                        <h2>Order Summary</h2>
                        <div class="order-items">
                            <?php if (empty($_SESSION['cart'])): ?>
                                <div class="empty-cart">Your cart is empty</div>
                            <?php else: ?>
                                <?php foreach ($_SESSION['cart'] as $item): ?>
                                    <div class="order-item">
                                        <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                                        <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="order-total">
                            <span>Total:</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="place-order-btn" <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>>Place Order</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>