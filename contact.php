<?php
include 'config.php';
$title = 'Contact';
include 'header.php';
?>
<h3>Contact</h3>
<p>Write to us at <a href="mailto:<?= e($shop_email) ?>"><?= e($shop_email) ?></a>.</p>
<?php include 'footer.php'; ?>
