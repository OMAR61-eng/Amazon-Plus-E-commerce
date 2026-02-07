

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
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Category deleted successfully.";
    } else {
        $message = "Error deleting category. It might be linked to products.";
    }
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    if ($stmt->execute()) {
        $message = "Category added successfully.";
    } else {
        $message = "Error adding category.";
    }
}

$page_title = "Manage Categories";
include 'includes/admin_head.php';
?>

<?php include 'includes/admin_header.php'; ?>

    <div class="admin-header">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.5rem;">Manage Categories</h1>
            <p style="color: var(--text-muted);">Create and manage product categories.</p>
        </div>
    </div>

    <?php if($message): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid #a7f3d0;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 1.5rem; height: fit-content;">
            <h3 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);">Add New Category</h3>
            <form method="POST" action="categories.php">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Category Name</label>
                    <input type="text" name="name" placeholder="Enter category name..." required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md);">
                </div>
                <button type="submit" class="btn" style="width: 100%; background: var(--primary); color: #fff; padding: 0.75rem; border-radius: var(--radius-md); border: none; font-weight: 500; cursor: pointer;">Add Category</button>
            </form>
        </div>

        <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 1.5rem;">
            <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);">Category List</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM categories ORDER BY id ASC";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td><strong>#{$row['id']}</strong></td>
                            <td><div style='font-weight: 500; color: var(--text-main);'>{$row['name']}</div></td>
                            <td>
                                <a href='categories.php?action=delete&id={$row['id']}' class='action-btn btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</main>
</div>
</body>
</html>
