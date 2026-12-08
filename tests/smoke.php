<?php
// Usage : php tests/smoke.php http://127.0.0.1:8000
// Utilise une base de TEST fraîchement créée avec database/schema.sql : le script y écrit.
if (PHP_SAPI !== 'cli') exit;
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$db = new mysqli(getenv('DB_HOST') ?: 'localhost', getenv('DB_USER') ?: 'bolt', getenv('DB_PASSWORD') ?: '', getenv('DB_NAME') ?: 'bolt');

function client() {
  $c = curl_init();
  curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_COOKIEFILE => '']);
  return $c;
}
function get($c, $path) {
  global $base;
  curl_setopt_array($c, [CURLOPT_URL => "$base/$path", CURLOPT_HTTPGET => true]);
  return curl_exec($c);
}
function send($c, $path, $data = [], $csrf = true) {
  global $base;
  if ($csrf) {
    preg_match('/name="csrf" value="(\w+)"/', get($c, 'products.php'), $m);
    $data['csrf'] = $m[1];
  }
  curl_setopt_array($c, [CURLOPT_URL => "$base/$path", CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($data)]);
  return curl_exec($c);
}
function check($label, $ok) {
  echo ($ok ? 'OK   ' : 'FAIL ') . $label . "\n";
  if (!$ok) exit(1);
}
function stock($id) {
  global $db;
  return (int) $db->query("SELECT qty FROM products WHERE id = $id")->fetch_column();
}

$visitor = client();
foreach (['index', 'about', 'contact', 'products', 'cart', 'login', 'register'] as $p) {
  $html = get($visitor, "$p.php");
  check("$p.php s'affiche", curl_getinfo($visitor, CURLINFO_HTTP_CODE) === 200 && str_contains($html, '</html>') && !str_contains($html, 'Warning'));
}
send($visitor, 'admin-update.php', ['quantity' => [1 => 50]]);
check('un visiteur ne peut pas modifier le stock', stock(1) === 10);
send($visitor, 'update-cart.php', ['action' => 'add', 'id' => 1]);
send($visitor, 'orders-update.php');
check('un visiteur ne peut pas commander', stock(1) === 10);

$user = client();
$email = 'u' . bin2hex(random_bytes(4)) . '@example.com';
$form = ['fname' => '<b>Ali</b>', 'lname' => "O'Neil", 'address' => 'x', 'city' => 'Tunis', 'pin' => '1000', 'email' => $email, 'pwd' => 'motdepasse1'];
check('inscription', str_contains(send($user, 'register.php', $form), 'Account created'));
check('email en double refusé', str_contains(send($user, 'register.php', $form), 'already registered'));
check('mauvais mot de passe refusé', str_contains(send($user, 'login.php', ['email' => $email, 'pwd' => 'faux']), 'Wrong email'));
check('injection SQL refusée', str_contains(send($user, 'login.php', ['email' => "' OR 1=1 -- ", 'pwd' => 'x']), 'Wrong email'));
check('connexion', str_contains(send($user, 'login.php', ['email' => $email, 'pwd' => 'motdepasse1']), 'My Account'));
check('le nom est échappé', str_contains(get($user, 'account.php'), '&lt;b&gt;Ali'));
send($user, 'admin-update.php', ['quantity' => [1 => 50]]);
check('un client ne peut pas modifier le stock', stock(1) === 10);
send($user, 'update-cart.php', ['action' => 'add', 'id' => 1], false);
check('requête sans jeton refusée', curl_getinfo($user, CURLINFO_HTTP_CODE) === 403);

send($user, 'update-cart.php', ['action' => 'add', 'id' => 1]);
check('commande avec apostrophe dans le nom', str_contains(send($user, 'orders-update.php'), 'Thank you') && stock(1) === 9);
check('commande listée', str_contains(get($user, 'orders.php'), 'running shoes'));

send($user, 'update-cart.php', ['action' => 'add', 'id' => 2]);
send($user, 'update-cart.php', ['action' => 'add', 'id' => 3]);
send($user, 'update-cart.php', ['action' => 'add', 'id' => 3]);
check('panier limité au stock', str_contains(send($user, 'update-cart.php', ['action' => 'add', 'id' => 3]), 'Not enough stock'));
$db->query('UPDATE products SET qty = 1 WHERE id = 3');
$html = send($user, 'orders-update.php');
check('stock insuffisant : rien enregistré, panier conservé', str_contains($html, 'was not placed') && str_contains($html, 'Football') && stock(2) === 20 && stock(3) === 1);

check('changement de mot de passe sans l\'ancien refusé', str_contains(send($user, 'update.php', ['pwd' => 'nouveaupasse'] + $form), 'current password'));
$db->query("UPDATE users SET type = 'admin' WHERE email = '$email'");
send($user, 'logout.php');
check('déconnexion', str_contains(get($user, 'account.php'), 'Log In'));
send($user, 'login.php', ['email' => $email, 'pwd' => 'motdepasse1']);
send($user, 'admin-update.php', ['quantity' => [2 => 5, 3 => -99]]);
check('un admin modifie le bon produit', stock(2) === 25 && stock(3) === 0);
echo "Tous les tests passent.\n";
