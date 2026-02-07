

<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch stats
$revenue_query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status != 'canceled'";
$revenue_result = $conn->query($revenue_query);
$revenue = $revenue_result->fetch_assoc()['total_revenue'] ?? 0;

$stock_query = "SELECT SUM(stock_quantity) as total_stock FROM products";
$stock_result = $conn->query($stock_query);
$stock = $stock_result->fetch_assoc()['total_stock'] ?? 0;

$orders_query = "SELECT COUNT(*) as total_orders FROM orders";
$orders_result = $conn->query($orders_query);
$total_orders = $orders_result->fetch_assoc()['total_orders'] ?? 0;

$page_title = "Dashboard";
include 'includes/admin_head.php';
?>

<?php include 'includes/admin_header.php'; ?>

    <div class="admin-header">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.5rem;">Dashboard</h1>
            <p style="color: var(--text-muted);">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>
        <div>
            <span style="background: #fff; padding: 0.5rem 1rem; border-radius: 99px; font-size: 0.9rem; font-weight: 500; color: var(--text-muted); border: 1px solid var(--border);"><?php echo date('F j, Y'); ?></span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" style="color: #10b981;">$<?php echo number_format($revenue, 2); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Stock</div>
            <div class="stat-value" style="color: #6366f1;"><?php echo number_format($stock); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value" style="color: #f59e0b;"><?php echo number_format($total_orders); ?></div>
        </div>
    </div>

    <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 1.5rem;">
        <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);">Recent Orders</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_orders_sql = "SELECT o.id, u.name, o.total_amount, o.status, o.order_date 
                                      FROM orders o 
                                      JOIN users u ON o.user_id = u.id 
                                      ORDER BY o.order_date DESC LIMIT 5";
                $recent_orders_result = $conn->query($recent_orders_sql);
                
                if ($recent_orders_result && $recent_orders_result->num_rows > 0) {
                    while($order = $recent_orders_result->fetch_assoc()) {
                        $status_color = match($order['status']) {
                            'completed', 'delivered' => '#d1fae5; color: #065f46',
                            'shipped' => '#dbeafe; color: #1e40af',
                            'canceled' => '#fee2e2; color: #991b1b',
                            default => '#fef3c7; color: #92400e'
                        };
                        
                        echo "<tr>
                            <td><strong>#{$order['id']}</strong></td>
                            <td>" . htmlspecialchars($order['name']) . "</td>
                            <td>$" . number_format($order['total_amount'], 2) . "</td>
                            <td><span style='background: $status_color; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.85rem; font-weight: 500; text-transform: capitalize;'>{$order['status']}</span></td>
                            <td>" . date('M j, Y', strtotime($order['order_date'])) . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; color: var(--text-muted); padding: 2rem;'>No recent orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</main>
</div>
</body>
</html>
