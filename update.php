<?php
include 'config.php';
require_login();
require_post();

$values = array_map('post', ['fname', 'lname', 'address', 'city', 'pin']);
$pwd = is_string($_POST['pwd'] ?? null) ? $_POST['pwd'] : '';
$current = is_string($_POST['current_pwd'] ?? null) ? $_POST['current_pwd'] : '';
$hash = $mysqli->execute_query('SELECT password FROM users WHERE id = ?', [$_SESSION['id']])->fetch_column();

if (in_array('', $values, true)) {
  $_SESSION['flash'] = 'Please fill in every field.';
} elseif ($pwd !== '' && (strlen($pwd) < 8 || !password_verify($current, $hash))) {
  $_SESSION['flash'] = 'Check your current password; the new one needs at least 8 characters.';
} else {
  if ($pwd !== '') $hash = password_hash($pwd, PASSWORD_DEFAULT);
  try {
    $mysqli->execute_query(
      'UPDATE users SET fname = ?, lname = ?, address = ?, city = ?, pin = ?, password = ? WHERE id = ?',
      [...$values, $hash, $_SESSION['id']]
    );
    $_SESSION['fname'] = $values[0];
    $_SESSION['flash'] = 'Account updated.';
  } catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1406) throw $ex;
    $_SESSION['flash'] = 'One of the fields is too long.';
  }
}
redirect('account.php');
