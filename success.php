<?php
include 'config.php';
require_login();
$title = 'Order placed';
include 'header.php';
?>
<h3>Thank you!</h3>
<p>Your order has been placed. <a href="orders.php">See my orders</a>.</p>
<?php include 'footer.php'; ?>
