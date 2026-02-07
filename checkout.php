<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = false;
$error = "";

// Calculate Total
$total_amount = 0;
$cart_items = [];
$ids = implode(',', array_keys($_SESSION['cart']));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    $qty = $_SESSION['cart'][$row['id']];
    $total_amount += $row['price'] * $qty;
    $cart_items[] = ['id' => $row['id'], 'price' => $row['price'], 'qty' => $qty];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process Order
    $address = $_POST['address']; // In real app, validate this
    // Payment details would be processed here (mock)

    $conn->begin_transaction();
    try {
        // Insert Order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("id", $user_id, $total_amount);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert Order Items and Update Stock
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");

        foreach ($cart_items as $item) {
            $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['qty'], $item['price']);
            $stmt_item->execute();

            $stmt_stock->bind_param("ii", $item['qty'], $item['id']);
            $stmt_stock->execute();
        }

        $conn->commit();
        $_SESSION['cart'] = []; // Clear cart
        $success = true;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Order failed: " . $e->getMessage();
    }
}
?>

<?php
$page_title = "Checkout";
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
    <?php if ($success): ?>
        <div class="overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999;"></div>
        <div class="success-popup" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; padding: 3rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); text-align: center; z-index: 1000; max-width: 500px; width: 90%;">
            <div style="color: #10b981; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <h2 style="color: var(--text-main); margin-bottom: 0.5rem; font-family: var(--font-heading);">Order Placed Successfully!</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Thank you for shopping with us.</p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="index.php" class="btn">Continue Shopping</a>
                <a href="profile.php" class="btn" style="background: var(--bg-input); color: var(--text-main); border: 1px solid var(--border);">View Orders</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="checkout-container" style="max-width: 800px; margin: 0 auto; display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            <h1 class="page-title" style="margin-bottom: 1.5rem;">Checkout</h1>
            <?php if($error) echo "<div style='background-color: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: var(--radius-md); margin-bottom: 1rem;'>$error</div>"; ?>
            
            <form method="POST" action="">
                <h3 style="margin-bottom: 1rem; font-family: var(--font-heading);">Shipping Address</h3>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" readonly style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--bg-input);">
                </div>
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Address</label>
                    <textarea name="address" required placeholder="Enter delivery address..." style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); min-height: 100px;"></textarea>
                </div>

                <h3 style="margin-bottom: 1rem; font-family: var(--font-heading);">Payment Method</h3>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Card Number (Mock)</label>
                    <input type="text" placeholder="xxxx-xxxx-xxxx-xxxx" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Expiry Date</label>
                        <input type="text" placeholder="MM/YY" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                    </div>
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">CVV</label>
                        <input type="text" placeholder="123" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                    </div>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Place Order</button>
            </form>
        </div>

        <div class="order-summary" style="background: var(--bg-input); padding: 1.5rem; border-radius: var(--radius-lg); height: fit-content;">
            <h3 style="margin-bottom: 1rem; font-family: var(--font-heading);">Order Summary</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Total Items:</span>
                <span style="font-weight: 500;"><?php echo count($cart_items); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                <span style="font-weight: 700; font-size: 1.1rem;">Order Total:</span>
                <span style="font-weight: 700; font-size: 1.1rem; color: var(--primary);">$<?php echo number_format($total_amount, 2); ?></span>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
