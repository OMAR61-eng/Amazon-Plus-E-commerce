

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
    // Prevent deleting self
    if ($id == $_SESSION['admin_id']) {
        $message = "You cannot delete yourself.";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "User deleted successfully.";
        } else {
            $message = "Error deleting user.";
        }
    }
}

$page_title = "Manage Users";
include 'includes/admin_head.php';
?>

<?php include 'includes/admin_header.php'; ?>

    <div class="admin-header">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.5rem;">Manage Users</h1>
            <p style="color: var(--text-muted);">View and manage registered users.</p>
        </div>
    </div>

    <?php if($message): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid #a7f3d0;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div style="background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); padding: 1.5rem;">
        <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--secondary);">User List</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Address</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM users ORDER BY id DESC";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    $role_color = match($row['role']) {
                        'admin' => '#fef3c7; color: #92400e',
                        default => '#dbeafe; color: #1e40af'
                    };
                    
                    echo "<tr>
                        <td><strong>#{$row['id']}</strong></td>
                        <td><div style='font-weight: 500; color: var(--text-main);'>{$row['name']}</div></td>
                        <td>{$row['email']}</td>
                        <td><span style='background: $role_color; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.85rem; font-weight: 500; text-transform: capitalize;'>{$row['role']}</span></td>
                        <td>" . (strlen($row['address']) > 30 ? substr($row['address'], 0, 30) . '...' : $row['address']) . "</td>
                        <td>" . date('M j, Y', strtotime($row['created_at'])) . "</td>
                        <td>";
                    if ($row['id'] != $_SESSION['admin_id']) {
                        echo "<a href='users.php?action=delete&id={$row['id']}' class='action-btn btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                    } else {
                        echo "<span style='color: #10b981; font-weight: 500; font-size: 0.85rem;'>Current User</span>";
                    }
                    echo "</td>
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
