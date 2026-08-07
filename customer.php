<?php
session_start();
require_once __DIR__ . '/functions.php';
requireCustomer();
include 'header.php';
?>
<div class="container">
    <h1>Customer Portal</h1>
    <p>Welcome, <?php echo escape($_SESSION['user']['username']); ?>. Browse services, request previews, and initiate payments.</p>

    <div class="grid">
        <section>
            <h2>Request Preview</h2>
            <p>Create a sample preview request and view the output.</p>
            <a class="button" href="preview.php?sample=customer">Launch Preview</a>
        </section>

        <section>
            <h2>Pay with M-Pesa</h2>
            <form method="post" action="mpesa.php">
                <label>Phone Number<input type="tel" name="phone" placeholder="2547XXXXXXXX" required></label>
                <label>Amount (KES)<input type="number" name="amount" min="10" value="100" required></label>
                <button type="submit">Send Payment Request</button>
            </form>
        </section>
    </div>

    <p><a href="logout.php" class="button button-secondary">Logout</a></p>
</div>
<?php include 'footer.php';
