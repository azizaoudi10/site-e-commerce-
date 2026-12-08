<?php
include 'config.php';
require_admin();
$title = 'Admin';
include 'header.php';
$products = $mysqli->query('SELECT id, product_code, product_name, qty FROM products ORDER BY id');
?>
<h3>Stock</h3>
<p>Enter the units to add, or a negative number to remove some.</p>
<form method="POST" action="admin-update.php">
  <?= csrf_field() ?>
  <table>
    <tr><th>Code</th><th>Name</th><th>In stock</th><th>Change</th></tr>
    <?php foreach ($products as $p): ?>
    <tr>
      <td><?= e($p['product_code']) ?></td><td><?= e($p['product_name']) ?></td><td><?= (int) $p['qty'] ?></td>
      <td><input type="number" name="quantity[<?= (int) $p['id'] ?>]" aria-label="Change for <?= e($p['product_name']) ?>"></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <button class="button">Update</button>
</form>
<?php include 'footer.php'; ?>
