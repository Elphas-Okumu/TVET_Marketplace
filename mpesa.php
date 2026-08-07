<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/config.php';

initializeDatabase();

if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'customer') {
    $role = 'customer';
} elseif (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    $role = 'admin';
} else {
    header('Location: index.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitizeText($_POST['phone'] ?? '');
    $amount = (float) ($_POST['amount'] ?? 0);

    if ($phone && $amount > 0 && $role === 'customer') {
        if (savePaymentRequest($_SESSION['user']['username'], $phone, $amount)) {
            $message = "M-Pesa payment request sent to {$phone} for KES {$amount}.";
        } else {
            $message = 'Unable to save the payment request. Please try again.';
        }
    } else {
        $message = 'Please provide a valid phone number and amount.';
    }
}

include 'header.php';
?>
<div class="container">
    <h1>M-Pesa Integration Demo</h1>
    <p>This page simulates an M-Pesa payment request in the demo project.</p>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo escape($message); ?></div>
    <?php endif; ?>

    <?php if ($role === 'admin'): ?>
        <section>
            <h2>Admin Payment Simulator</h2>
            <p>The admin can view payment activity from the customer side.</p>
            <p>Use the customer portal to send real payment requests.</p>
        </section>
    <?php else: ?>
        <section>
            <h2>Customer Payment Request</h2>
            <form method="post" action="mpesa.php">
                <label>Phone Number<input type="tel" name="phone" placeholder="2547XXXXXXXX" required></label>
                <label>Amount (KES)<input type="number" name="amount" min="10" value="100" required></label>
                <button type="submit">Send Payment Request</button>
            </form>
        </section>
    <?php endif; ?>

    <p><a href="<?php echo $role === 'admin' ? 'admin.php' : 'customer.php'; ?>" class="button button-secondary">Back</a></p>
</div>
<?php include 'footer.php';
