<?php
// Cart management functions

function addToCart($item_name, $item_price) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if item already exists in cart
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $item_name) {
            $item['quantity'] += 1;
            return true;
        }
    }
    
    // Add new item
    $_SESSION['cart'][] = [
        'name' => $item_name,
        'price' => $item_price,
        'quantity' => 1
    ];
    
    return true;
}

function removeFromCart($item_index) {
    if (isset($_SESSION['cart'][$item_index])) {
        unset($_SESSION['cart'][$item_index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        return true;
    }
    return false;
}

function updateCartQuantity($item_index, $new_quantity) {
    if (isset($_SESSION['cart'][$item_index])) {
        if ($new_quantity <= 0) {
            removeFromCart($item_index);
        } else {
            $_SESSION['cart'][$item_index]['quantity'] = $new_quantity;
        }
        return true;
    }
    return false;
}

function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    }
    return $total;
}

function clearCart() {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $item_index = $_POST['item_index'] ?? null;
    
    switch ($action) {
        case 'increase':
            if ($item_index !== null && isset($_SESSION['cart'][$item_index])) {
                $_SESSION['cart'][$item_index]['quantity'] += 1;
            }
            break;
            
        case 'decrease':
            if ($item_index !== null && isset($_SESSION['cart'][$item_index])) {
                if ($_SESSION['cart'][$item_index]['quantity'] > 1) {
                    $_SESSION['cart'][$item_index]['quantity'] -= 1;
                } else {
                    removeFromCart($item_index);
                }
            }
            break;
            
        case 'remove':
            if ($item_index !== null) {
                removeFromCart($item_index);
            }
            break;
    }
    
    // Redirect back to prevent form resubmission
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>