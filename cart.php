<?php
include 'includes/db_connect.php';
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        header("Location: cart.php");
        exit();
    }
    elseif ($_POST['action'] == 'update') {
        foreach ($_POST['quantities'] as $pid => $qty) {
            if ($qty > 0) {
                $_SESSION['cart'][$pid] = intval($qty);
            } else {
                unset($_SESSION['cart'][$pid]);
            }
        }
        header("Location: cart.php");
        exit();
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Fetch Cart Details
$cart_items = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $row['qty'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['qty'];
        $total_price += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>

<?php
$page_title = "Shopping Cart";
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
    <h1 class="page-title">Shopping Cart</h1>
    
    <?php if (empty($cart_items)): ?>
        <div style="background: var(--bg-card); padding: 3rem; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); margin-bottom: 1rem;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
            <p style="font-size: 1.2rem; color: var(--text-muted); margin-bottom: 1.5rem;">Your cart is empty.</p>
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-container" style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            <form action="cart.php" method="POST" id="cart-form">
                <input type="hidden" name="action" value="update">
                <table class="cart-table" style="width: 100%; border-collapse: collapse; margin-bottom: 2rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border);">
                            <th style="text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600;">Product</th>
                            <th style="text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600;">Price</th>
                            <th style="text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600;">Quantity</th>
                            <th style="text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600;">Subtotal</th>
                            <th style="text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1.5rem 1rem;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <img src="<?php echo $item['image_url']; ?>" style="width: 60px; height: 60px; object-fit: contain; background: #fff; padding: 0.25rem; border: 1px solid var(--border); border-radius: var(--radius-sm);">
                                    <a href="product_details.php?id=<?php echo $item['id']; ?>" style="font-weight: 500; color: var(--text-main);">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                </div>
                            </td>
                            <td style="padding: 1.5rem 1rem; font-weight: 500;">$<?php echo number_format($item['price'], 2); ?></td>
                            <td style="padding: 1.5rem 1rem;">
                                <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>" min="1" style="width: 70px; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--radius-md);" onchange="document.getElementById('cart-form').submit()">
                            </td>
                            <td style="padding: 1.5rem 1rem; font-weight: 600; color: var(--primary);">$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td style="padding: 1.5rem 1rem;">
                                <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="remove-link" style="color: #ef4444; font-size: 0.9rem; font-weight: 500;">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <noscript>
                        <button type="submit" class="btn" style="background: var(--bg-input); color: var(--text-main); border: 1px solid var(--border);">Update Cart</button>
                    </noscript>
                    
                    <div class="cart-summary" style="text-align: right; margin-left: auto;">
                        <p style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">Subtotal (<?php echo count($cart_items); ?> items): <span style="color: var(--primary);">$<?php echo number_format($total_price, 2); ?></span></p>
                        <a href="checkout.php" class="btn">Proceed to Checkout</a>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
