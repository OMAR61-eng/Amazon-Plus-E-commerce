

<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Product deleted successfully.";
    } else {
        $message = "Error deleting product.";
    }
}

// Handle Add/Edit
$id = "";
$name = "";
$description = "";
$price = "";
$stock_quantity = "";
$category_id = "";
$image_url = "";
$is_edit = false;

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $is_edit = true;
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $name = $row['name'];
        $description = $row['description'];
        $price = $row['price'];
        $stock_quantity = $row['stock_quantity'];
        $category_id = $row['category_id'];
        $image_url = $row['image_url'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];
    $image_url = $_POST['image_url'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock_quantity=?, category_id=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssdiisi", $name, $description, $price, $stock_quantity, $category_id, $image_url, $id);
        if ($stmt->execute()) {
            $message = "Product updated successfully.";
            // Reset form
            $is_edit = false; $id = ""; $name = ""; $description = ""; $price = ""; $stock_quantity = ""; $category_id = ""; $image_url = "";
        } else {
            $message = "Error updating product.";
        }
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock_quantity, category_id, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiis", $name, $description, $price, $stock_quantity, $category_id, $image_url);
        if ($stmt->execute()) {
            $message = "Product added successfully.";
        } else {
            $message = "Error adding product.";
        }
    }
}

// Fetch Categories for Dropdown
$categories = $conn->query("SELECT * FROM categories");

$page_title = "Manage Products";
include 'includes/admin_head.php';
?>

<?php include 'includes/admin_header.php'; ?>

    <div class="admin-header">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.5rem;">Manage Products</h1>
            <p style="color: var(--text-muted);">Add, edit, or remove products from your catalog.</p>
        </div>
    </div>

    <?php if($message): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid #a7f3d0;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 2rem; margin-bottom: 2rem;">
        <h3 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);"><?php echo $is_edit ? "Edit Product" : "Add New Product"; ?></h3>
        <form method="POST" action="products.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Product Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Enter product name..." required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); background-color: #fff;">
                        <option value="">Select Category</option>
                        <?php 
                        $categories->data_seek(0);
                        while($cat = $categories->fetch_assoc()) {
                            $selected = ($cat['id'] == $category_id) ? "selected" : "";
                            echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Description</label>
                <textarea name="description" placeholder="Enter product description..." style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); min-height: 100px;"><?php echo htmlspecialchars($description); ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Price ($)</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $price; ?>" placeholder="0.00" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="<?php echo $stock_quantity; ?>" placeholder="0" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Image URL</label>
                    <input type="text" name="image_url" value="<?php echo htmlspecialchars($image_url); ?>" placeholder="https://example.com/image.jpg" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="background: var(--primary); color: #fff; padding: 0.75rem 1.5rem; border-radius: var(--radius-md); border: none; font-weight: 500; cursor: pointer;"><?php echo $is_edit ? "Update Product" : "Add Product"; ?></button>
                <?php if($is_edit): ?>
                    <a href='products.php' class='btn' style='background: #f3f4f6; color: var(--text-main); padding: 0.75rem 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border); text-decoration: none; display: inline-block;'>Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 1.5rem;">
        <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);">Product List</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td><strong>#{$row['id']}</strong></td>
                        <td><img src='{$row['image_url']}' style='width: 48px; height: 48px; object-fit: contain; border-radius: var(--radius-sm); border: 1px solid var(--border); padding: 2px;'></td>
                        <td><div style='font-weight: 500; color: var(--text-main);'>{$row['name']}</div></td>
                        <td><strong>\$" . number_format($row['price'], 2) . "</strong></td>
                        <td>{$row['stock_quantity']}</td>
                        <td><span style='background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.85rem; color: var(--text-muted);'>{$row['category_name']}</span></td>
                        <td>
                            <div style='display: flex; gap: 0.5rem;'>
                                <a href='products.php?action=edit&id={$row['id']}' class='action-btn btn-edit'>Edit</a>
                                <a href='products.php?action=delete&id={$row['id']}' class='action-btn btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </div>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</main>
</div>
</body>
</html>
