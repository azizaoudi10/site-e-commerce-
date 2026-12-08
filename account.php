<?php
include 'config.php';
require_login();
$title = 'My Account';
include 'header.php';
$user = $mysqli->execute_query('SELECT * FROM users WHERE id = ?', [$_SESSION['id']])->fetch_assoc();
$fields = ['fname' => 'First Name', 'lname' => 'Last Name', 'address' => 'Address', 'city' => 'City', 'pin' => 'Pin Code'];
?>
<h3>Hi <?= e($user['fname']) ?></h3>
<h4>Account Details</h4>
<p>Change what you need, then click on Update.</p>
<form method="POST" action="update.php">
  <?= csrf_field() ?>
  <?php foreach ($fields as $name => $label): ?>
  <label><?= $label ?> <input type="text" name="<?= $name ?>" value="<?= e($user[$name]) ?>" required></label>
  <?php endforeach; ?>
  <p>Email: <?= e($user['email']) ?></p>
  <label>New password (leave empty to keep the current one)
    <input type="password" name="pwd" minlength="8" autocomplete="new-password"></label>
  <label>Current password (only to change it)
    <input type="password" name="current_pwd" autocomplete="current-password"></label>
  <button class="button">Update</button>
  <button type="reset" class="button secondary">Reset</button>
</form>
<?php include 'footer.php'; ?>
