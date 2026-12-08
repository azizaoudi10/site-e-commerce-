<?php
include 'config.php';
require_admin();
require_post();

foreach ((array) ($_POST['quantity'] ?? []) as $id => $change) {
  $change = filter_var($change, FILTER_VALIDATE_INT, ['options' => ['min_range' => -100000, 'max_range' => 100000]]);
  if ($change) {
    $mysqli->execute_query('UPDATE products SET qty = GREATEST(0, qty + ?) WHERE id = ?', [$change, (int) $id]);
  }
}
$_SESSION['flash'] = 'Stock updated.';
redirect('admin.php');
