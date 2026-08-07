<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user']) && ($_SESSION['user']['role'] === 'customer' || $_SESSION['user']['role'] === 'admin')) {
    $role = $_SESSION['user']['role'];
} else {
    header('Location: index.php');
    exit;
}

$sample = $_GET['sample'] ?? 'default';
$previewText = '';

switch ($sample) {
    case 'customer':
        $previewText = 'Customer preview: This is a live sample of your request output with customer-specific formatting.';
        break;
    case '1':
        $previewText = 'Admin preview: Template and layout preview for the admin module.';
        break;
    default:
        $previewText = 'Default preview: This preview engine shows a simple HTML/PHP demo with live content rendering.';
        break;
}

include 'header.php';
?>
<div class="container">
    <h1>Preview Engine</h1>
    <p>Role: <?php echo escape($role); ?></p>
    <div class="preview-box">
        <h2>Sample Output</h2>
        <pre><?php echo escape($previewText); ?></pre>
    </div>
    <p><a href="<?php echo $role === 'admin' ? 'admin.php' : 'customer.php'; ?>" class="button button-secondary">Back</a></p>
</div>
<?php include 'footer.php';
