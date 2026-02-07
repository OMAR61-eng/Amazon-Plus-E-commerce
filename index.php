<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include 'includes/db_connect.php';
session_start();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="main-layout">
        <aside class="sidebar">
            <h3>Categories</h3>
            <ul>
                <li><a href="index.php" class="<?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All Categories</a></li>
                <?php
                $cat_sql = "SELECT * FROM categories";
                $cat_result = $conn->query($cat_sql);
                if ($cat_result) {
                    while($cat = $cat_result->fetch_assoc()) {
                        $active_class = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : '';
                        echo "<li><a href='index.php?category={$cat['id']}' class='$active_class'>{$cat['name']}</a></li>";
                    }
                }
                ?>
            </ul>
        </aside>

        <main class="content">
            <h2 class="page-title">
                <?php 
                if(isset($_GET['search'])) echo "Results for \"" . htmlspecialchars($_GET['search']) . "\"";
                elseif(isset($_GET['category'])) echo "Category Results";
                else echo "Featured Products";
                ?>
            </h2>
            
            <div class="product-grid">
                <?php
                $where_clauses = [];
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    $search = $conn->real_escape_string($_GET['search']);
                    $where_clauses[] = "name LIKE '%$search%'";
                }
                if (isset($_GET['category']) && !empty($_GET['category'])) {
                    $category_id = intval($_GET['category']);
                    $where_clauses[] = "category_id = $category_id";
                }

                $sql = "SELECT * FROM products";
                if (!empty($where_clauses)) {
                    $sql .= " WHERE " . implode(' AND ', $where_clauses);
                }
                $sql .= " ORDER BY id DESC";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "
                        <div class='product-card'>
                            <a href='product_details.php?id={$row['id']}'>
                                <div class='product-image-wrapper'>
                                    <img src='{$row['image_url']}' alt='{$row['name']}'>
                                </div>
                                <div class='product-details-mini'>
                                    <div class='product-title'>{$row['name']}</div>
                                    <div class='product-price'>$" . number_format($row['price'], 2) . "</div>
                                    <button class='btn'>View Details</button>
                                </div>
                            </a>
                        </div>
                        ";
                    }
                } else {
                    echo "<p>No products found.</p>";
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
