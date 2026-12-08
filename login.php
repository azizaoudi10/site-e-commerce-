<?php
include 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_post();
  // shortcut: aucune limite de tentatives, à ajouter avant une mise en ligne
  $user = $mysqli->execute_query('SELECT * FROM users WHERE email = ?', [post('email')])->fetch_object();
  if ($user && is_string($_POST['pwd'] ?? null) && password_verify($_POST['pwd'], $user->password)) {
    session_regenerate_id(true);
    $_SESSION['id'] = $user->id;
    $_SESSION['username'] = $user->email;
    $_SESSION['fname'] = $user->fname;
    $_SESSION['type'] = $user->type;
    redirect(is_admin() ? 'admin.php' : 'products.php');
  }
  $error = 'Wrong email or password.';
}
$title = 'Log In';
include 'header.php';
?>
<h3>Log In</h3>
<?php if ($error): ?><div class="alert-box alert" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
  <?= csrf_field() ?>
  <label>Email <input type="email" name="email" required autocomplete="username"></label>
  <label>Password <input type="password" name="pwd" required autocomplete="current-password"></label>
  <button class="button">Log In</button>
</form>
<?php include 'footer.php'; ?>
