<?php
include 'config.php';
require_post();

$id = (int) post('id');
$quantity = $_SESSION['cart'][$id] ?? 0;

switch (post('action')) {
  case 'add':
    $stock = $mysqli->execute_query('SELECT qty FROM products WHERE id = ?', [$id])->fetch_column();
    if ($stock !== false && $quantity < $stock) {
      $_SESSION['cart'][$id] = $quantity + 1;
    } else {
      $_SESSION['flash'] = 'Not enough stock for this product.';
    }
    break;
  case 'remove':
    if ($quantity > 1) $_SESSION['cart'][$id] = $quantity - 1;
    else unset($_SESSION['cart'][$id]);
    break;
  case 'empty':
    unset($_SESSION['cart']);
    break;
}
redirect('cart.php');
