<?php
include 'config.php';
$title = 'Products';
include 'header.php';
$products = $mysqli->query('SELECT id, product_code, product_name, product_desc, qty, price FROM products ORDER BY id');
?>
<h3>Products</h3>
<ul class="small-block-grid-1 medium-block-grid-3">
  <?php foreach ($products as $p): ?>
  <li><div class="panel">
    <h4><?= e($p['product_name']) ?></h4>
    <p><?= e($p['product_desc']) ?></p>
    <p>Code: <?= e($p['product_code']) ?><br>In stock: <?= (int) $p['qty'] ?><br><strong><?= $currency . e($p['price']) ?></strong></p>
    <?php if ($p['qty'] > 0): ?>
    <form method="POST" action="update-cart.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
      <button name="action" value="add" class="button small">Add to cart</button>
    </form>
    <?php else: ?>
    <p>Out of stock</p>
    <?php endif; ?>
  </div></li>
  <?php endforeach; ?>
</ul>
<?php include 'footer.php'; ?>
