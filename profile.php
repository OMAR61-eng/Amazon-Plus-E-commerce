<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch User Details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch Order History
$order_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt_orders = $conn->prepare($order_sql);
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();
?>

<?php
$page_title = "Your Profile";
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
    <div class="profile-container" style="max-width: 900px; margin: 0 auto;">
        <h1 class="page-title" style="margin-bottom: 2rem;">Your Account</h1>
        
        <div class="user-info" style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius-lg); border: 1px solid var(--border); margin-bottom: 3rem; box-shadow: var(--shadow-sm);">
            <h3 style="margin-bottom: 1.5rem; font-family: var(--font-heading); border-bottom: 1px solid var(--border); padding-bottom: 1rem;">Profile Details</h3>
            <div style="display: grid; gap: 1rem;">
                <p><strong style="color: var(--text-muted); width: 100px; display: inline-block;">Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                <p><strong style="color: var(--text-muted); width: 100px; display: inline-block;">Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong style="color: var(--text-muted); width: 100px; display: inline-block;">Address:</strong> <?php echo nl2br(htmlspecialchars($user['address'])); ?></p>
            </div>
        </div>

        <h2 style="font-family: var(--font-heading); margin-bottom: 1.5rem;">Your Orders</h2>
        <?php if ($orders_result->num_rows > 0): ?>
            <div style="display: grid; gap: 1.5rem;">
            <?php while($order = $orders_result->fetch_assoc()): ?>
                <div class="order-card" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm);">
                    <div class="order-header" style="background: var(--bg-input); padding: 1rem 1.5rem; display: flex; justify-content: space-between; font-size: 0.9rem; color: var(--text-muted); border-bottom: 1px solid var(--border);">
                        <div>
                            <span style="display: block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Order Placed</span>
                            <span style="color: var(--text-main); font-weight: 500;"><?php echo date("F j, Y", strtotime($order['order_date'])); ?></span>
                        </div>
                        <div>
                            <span style="display: block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Total</span>
                            <span style="color: var(--text-main); font-weight: 500;">$<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                        <div>
                            <span style="display: block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Order #</span>
                            <span style="color: var(--text-main); font-weight: 500;"><?php echo $order['id']; ?></span>
                        </div>
                    </div>
                    <div class="order-body" style="padding: 1.5rem;">
                        <div class="order-status" style="margin-bottom: 1.5rem; font-weight: 600; color: <?php echo $order['status'] == 'completed' ? '#10b981' : '#f59e0b'; ?>;">
                            Status: <?php echo ucfirst($order['status']); ?>
                        </div>
                        
                        <div class="order-items-list" style="display: grid; gap: 1rem;">
                            <?php
                            // Fetch items for this order
                            $oid = $order['id'];
                            $items_sql = "SELECT oi.*, p.name, p.image_url FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $oid";
                            $items_result = $conn->query($items_sql);
                            while($item = $items_result->fetch_assoc()) {
                                echo "
                                <div class='order-item' style='display: flex; align-items: center; gap: 1.5rem;'>
                                    <img src='{$item['image_url']}' style='width: 60px; height: 60px; object-fit: contain; background: #fff; padding: 0.25rem; border: 1px solid var(--border); border-radius: var(--radius-sm);'>
                                    <div>
                                        <a href='product_details.php?id={$item['product_id']}' style='color: var(--primary); font-weight: 600; display: block; margin-bottom: 0.25rem;'>{$item['name']}</a>
                                        <div style='font-size: 0.9rem; color: var(--text-muted);'>Qty: {$item['quantity']}</div>
                                    </div>
                                </div>
                                ";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="background: var(--bg-card); padding: 3rem; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">You have no orders yet.</p>
                <a href="index.php" class="btn">Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
