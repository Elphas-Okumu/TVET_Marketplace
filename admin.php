<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/config.php';

initializeDatabase();
requireAdmin();
$customers = getCustomers();
$paymentRequests = getPaymentRequests();

include 'header.php';
?>
<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Manage customers, preview requests, and monitor payment activity.</p>

    <div class="grid">
        <section>
            <h2>Customers</h2>
            <ul>
                <?php foreach ($customers as $customer): ?>
                    <li><?php echo escape($customer['username']); ?> (<?php echo escape($customer['email']); ?>)</li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Preview Engine</h2>
            <p>View sample job previews and templates.</p>
            <a class="button" href="preview.php?sample=1">Open Preview Engine</a>
        </section>
    </div>

    <section>
        <h2>Payment Requests</h2>
        <?php if (empty($paymentRequests)): ?>
            <p>No payment requests have been submitted yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentRequests as $request): ?>
                        <tr>
                            <td><?php echo escape($request['username']); ?></td>
                            <td><?php echo escape($request['phone']); ?></td>
                            <td><?php echo escape(number_format($request['amount'], 2)); ?></td>
                            <td><?php echo escape($request['status']); ?></td>
                            <td><?php echo escape($request['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>M-Pesa Integration</h2>
        <p>Use the integration stub to test payment flow from the customer side.</p>
        <a class="button" href="mpesa.php">Open M-Pesa Demo</a>
    </section>

    <p><a href="logout.php" class="button button-secondary">Logout</a></p>
</div>
<?php include 'footer.php';
