<?php
include 'config.php';
$title = 'Shopping Cart';
include 'header.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<h3>Your Shopping Cart</h3>
<?php if (!$cart): ?>
<p>You have no items in your shopping cart.</p>
<?php else:
  $marks = implode(',', array_fill(0, count($cart), '?'));
  $products = $mysqli->execute_query("SELECT id, product_code, product_name, price FROM products WHERE id IN ($marks)", array_keys($cart));
?>
<table>
  <tr><th>Code</th><th>Name</th><th>Quantity</th><th>Cost</th></tr>
  <?php foreach ($products as $p):
    $quantity = $cart[$p['id']];
    $cost = $p['price'] * $quantity;
    $total += $cost;
  ?>
  <tr>
    <td><?= e($p['product_code']) ?></td>
    <td><?= e($p['product_name']) ?></td>
    <td>
      <form method="POST" action="update-cart.php" style="margin:0;">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <?= (int) $quantity ?>
        <button name="action" value="add" class="button" style="padding:5px;margin:0;" aria-label="Add one">+</button>
        <button name="action" value="remove" class="button alert" style="padding:5px;margin:0;" aria-label="Remove one">-</button>
      </form>
    </td>
    <td><?= $currency . number_format($cost, 2) ?></td>
  </tr>
  <?php endforeach; ?>
  <tr><td colspan="3" align="right">Total</td><td><?= $currency . number_format($total, 2) ?></td></tr>
</table>
<form method="POST" action="update-cart.php" style="display:inline;"><?= csrf_field() ?><button name="action" value="empty" class="button alert">Empty Cart</button></form>
<a href="products.php" class="button secondary">Continue Shopping</a>
<?php if (isset($_SESSION['username'])): ?>
<form method="POST" action="orders-update.php" style="display:inline;"><?= csrf_field() ?><button class="button success">Cash on delivery</button></form>
<?php else: ?>
<a href="login.php" class="button">Log in to order</a>
<?php endif; endif; ?>
<?php include 'footer.php'; ?>
