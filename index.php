<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/config.php';

initializeDatabase();

if (isset($_POST['login_type'])) {
    $username = sanitizeText($_POST['username'] ?? '');
    $password = sanitizeText($_POST['password'] ?? '');
    $loginType = $_POST['login_type'];

    if ($loginType === 'admin' && verifyAdmin($username, $password)) {
        $_SESSION['user'] = ['role' => 'admin', 'username' => $username];
        header('Location: admin.php');
        exit;
    }

    if ($loginType === 'customer' && verifyCustomer($username, $password)) {
        $_SESSION['user'] = ['role' => 'customer', 'username' => $username];
        header('Location: customer.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

include 'header.php';
?>
<div class="container">
    <h1>TVET Marketplace</h1>
    <p>Welcome to the TVET Marketplace demo project. Use the forms below to access the customer or admin module.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="grid">
        <section>
            <h2>Customer Login</h2>
            <form method="post" action="">
                <input type="hidden" name="login_type" value="customer">
                <label>Username<input type="text" name="username" required></label>
                <label>Password<input type="password" name="password" required></label>
                <button type="submit">Login as Customer</button>
            </form>
        </section>

        <section>
            <h2>Admin Login</h2>
            <form method="post" action="">
                <input type="hidden" name="login_type" value="admin">
                <label>Username<input type="text" name="username" required></label>
                <label>Password<input type="password" name="password" required></label>
                <button type="submit">Login as Admin</button>
            </form>
        </section>
    </div>

    <section class="info-card">
        <h2>Project Modules</h2>
        <ul>
            <li>Customer Module (customer.php)</li>
            <li>Admin Module (admin.php)</li>
            <li>M-Pesa Integration Stub (mpesa.php)</li>
            <li>Preview Engine (preview.php)</li>
            <li>Security Helpers (functions.php)</li>
        </ul>
    </section>
</div>
<?php include 'footer.php';
