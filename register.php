<?php
include 'config.php';
$fields = ['fname' => 'First Name', 'lname' => 'Last Name', 'address' => 'Address', 'city' => 'City', 'pin' => 'Pin Code'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_post();
  $values = array_map('post', array_keys($fields));
  $email = post('email');
  $pwd = is_string($_POST['pwd'] ?? null) ? $_POST['pwd'] : '';
  if (in_array('', $values, true) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please fill in every field with a valid email.';
  } elseif (strlen($pwd) < 8) {
    $error = 'The password needs at least 8 characters.';
  } else {
    try {
      $mysqli->execute_query(
        'INSERT INTO users (fname, lname, address, city, pin, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [...$values, $email, password_hash($pwd, PASSWORD_DEFAULT)]
      );
      $_SESSION['flash'] = 'Account created. You can log in.';
      redirect('login.php');
    } catch (mysqli_sql_exception $ex) {
      if ($ex->getCode() === 1062) $error = 'This email is already registered.';
      elseif ($ex->getCode() === 1406) $error = 'One of the fields is too long.';
      else throw $ex;
    }
  }
}
$title = 'Register';
include 'header.php';
?>
<h3>Register</h3>
<?php if ($error): ?><div class="alert-box alert" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
  <?= csrf_field() ?>
  <?php foreach ($fields as $name => $label): ?>
  <label><?= $label ?> <input type="text" name="<?= $name ?>" value="<?= e(post($name)) ?>" required></label>
  <?php endforeach; ?>
  <label>Email <input type="email" name="email" value="<?= e(post('email')) ?>" required autocomplete="username"></label>
  <label>Password <input type="password" name="pwd" required minlength="8" autocomplete="new-password"></label>
  <button class="button">Register</button>
</form>
<?php include 'footer.php'; ?>
