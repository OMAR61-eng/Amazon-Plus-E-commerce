<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Product not found.";
    exit();
}

$product = $result->fetch_assoc();
?>

<?php
$page_title = htmlspecialchars($product['name']);
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
    <div class="product-details-container">
        <div class="product-image-large">
            <img src="<?php echo $product['image_url']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="category-label">Category: <?php echo htmlspecialchars($product['category_name']); ?></div>
            
            <div class="price-large">$<?php echo number_format($product['price'], 2); ?></div>
            
            <div class="description">
                <h3>About this item</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <div class="add-to-cart-box">
                <?php if ($product['stock_quantity'] > 0): ?>
                    <div class="stock-status in-stock">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        In Stock
                    </div>
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="quantity-selector">
                            <label>Quantity:</label>
                            <select name="quantity">
                                <?php
                                for ($i = 1; $i <= min(10, $product['stock_quantity']); $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <div class="stock-status out-of-stock">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                        Out of Stock
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
