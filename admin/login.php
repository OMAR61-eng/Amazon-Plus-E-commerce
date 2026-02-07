

<?php
session_start();
include '../includes/db_connect.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // In a real app, use password_verify($password, $row['password'])
        // For this dummy data, we are using a fixed hash or simple comparison if we didn't hash dummy data properly.
        // The dummy data used '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' which is 'password'
        
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin account not found.";
    }
}

$page_title = "Admin Login";
include 'includes/admin_head.php';
?>

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div style="background: #fff; padding: 3rem; border-radius: var(--radius-lg); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-family: var(--font-heading); font-size: 1.75rem; font-weight: 700; color: var(--secondary); margin-bottom: 0.5rem;">Admin Login</h1>
            <p style="color: var(--text-muted);">Sign in to access the dashboard</p>
        </div>

        <?php if($error): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Email Address</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); font-size: 1rem;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-main);">Password</label>
                <input type="password" id="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-md); font-size: 1rem;">
            </div>
            <button type="submit" class="btn" style="width: 100%; background: var(--primary); color: #fff; padding: 0.75rem; border-radius: var(--radius-md); border: none; font-weight: 600; font-size: 1rem; cursor: pointer; transition: background 0.2s;">Sign In</button>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center;">
            <a href="../index.php" style="color: var(--text-muted); font-size: 0.9rem; text-decoration: none;">&larr; Back to Main Site</a>
        </div>
    </div>
</div>

</body>
</html>
