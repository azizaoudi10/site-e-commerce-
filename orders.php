<?php
include 'config.php';
require_login();
$title = 'My Orders';
include 'header.php';
$orders = $mysqli->execute_query('SELECT * FROM orders WHERE email = ? ORDER BY date DESC, id DESC', [$_SESSION['username']]);
?>
<h3>My Orders</h3>
<?php if (!$orders->num_rows): ?>
<p>You have no orders yet.</p>
<?php else: ?>
<table>
  <tr><th>Order</th><th>Date</th><th>Product</th><th>Units</th><th>Total</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td><?= (int) $o['id'] ?></td><td><?= e($o['date']) ?></td><td><?= e($o['product_name']) ?></td>
    <td><?= (int) $o['units'] ?></td><td><?= $currency . e($o['total']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php include 'footer.php'; ?>
