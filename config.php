<?php
// Paramètres surchargés par les variables d'environnement (voir README.md).
$currency = '₹';
$shop_email = getenv('SHOP_EMAIL') ?: 'contact@example.com';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = new mysqli(
  getenv('DB_HOST') ?: 'localhost',
  getenv('DB_USER') ?: 'bolt',
  getenv('DB_PASSWORD') ?: '',
  getenv('DB_NAME') ?: 'bolt'
);
$mysqli->set_charset('utf8mb4');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
  header('Location: ' . $url);
  exit;
}

function is_admin() {
  return ($_SESSION['type'] ?? '') === 'admin';
}

function require_login() {
  if (!isset($_SESSION['username'])) redirect('login.php');
}

function require_admin() {
  if (!is_admin()) redirect('index.php');
}

function csrf_field() {
  $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
  return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

/** À appeler en tête de toute page qui modifie des données. */
function require_post() {
  $sent = $_POST['csrf'] ?? '';
  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent) || $sent === '') {
    http_response_code(403);
    exit('Invalid request.');
  }
}

/** Champ texte de formulaire ; un tableau envoyé à la place compte comme vide. */
function post($name) {
  $value = $_POST[$name] ?? '';
  return is_string($value) ? trim($value) : '';
}
