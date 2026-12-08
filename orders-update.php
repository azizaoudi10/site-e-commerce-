<?php
include 'config.php';
require_login();
require_post();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) redirect('cart.php');
ksort($cart); // même ordre de verrouillage pour toutes les commandes : évite les interblocages

// Tout ou rien : si un article manque, aucune ligne n'est enregistrée et le panier est conservé.
$mysqli->begin_transaction();
foreach ($cart as $id => $quantity) {
  $p = $mysqli->execute_query('SELECT * FROM products WHERE id = ? FOR UPDATE', [$id])->fetch_object();
  if (!$p || $p->qty < $quantity) {
    $mysqli->rollback();
    $_SESSION['flash'] = 'Not enough stock for ' . ($p->product_name ?? 'a product') . '. Your order was not placed.';
    redirect('cart.php');
  }
  $mysqli->execute_query(
    'INSERT INTO orders (product_code, product_name, product_desc, price, units, total, email) VALUES (?, ?, ?, ?, ?, ?, ?)',
    [$p->product_code, $p->product_name, $p->product_desc, $p->price, $quantity, $p->price * $quantity, $_SESSION['username']]
  );
  $mysqli->execute_query('UPDATE products SET qty = qty - ? WHERE id = ?', [$quantity, $id]);
}
$mysqli->commit();

unset($_SESSION['cart']);
redirect('success.php');
