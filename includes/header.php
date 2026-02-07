<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/db_connect.php';

// Count items in cart
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cart_count += $quantity;
    }
}
?>

<header class="main-header">
    <div class="header-container">
        <a href="index.php" class="logo">
            <span class="logo-text">Amazon<span class="logo-accent">Prime</span></span>
        </a>
        
        <form action="index.php" method="GET" class="search-bar">
            <div class="search-wrapper">
                <input type="text" name="search" placeholder="Search for products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
            </div>
        </form>
        
        <nav class="nav-links">
            <a href="index.php" class="nav-item">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="nav-item user-menu">
                    <span>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="dropdown">
                        <a href="profile.php">Profile</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-item">Login</a>
                <a href="register.php" class="nav-item btn-primary-sm">Register</a>
            <?php endif; ?>
            <a href="cart.php" class="nav-item cart-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span class="cart-count"><?php echo $cart_count; ?></span>
            </a>
        </nav>
    </div>
</header>
