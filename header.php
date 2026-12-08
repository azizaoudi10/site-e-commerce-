<?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> || BOLT Sports Shop</title>
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/foundation.css">
  </head>
  <body>
    <nav class="top-bar" data-topbar role="navigation">
      <ul class="title-area">
        <li class="name"><h1><a href="index.php">BOLT Sports Shop</a></h1></li>
        <li class="toggle-topbar menu-icon"><a href="#"><span>Menu</span></a></li>
      </ul>
      <section class="top-bar-section">
        <ul class="right">
          <?php
          $links = ['about.php' => 'About', 'products.php' => 'Products', 'cart.php' => 'View Cart', 'orders.php' => 'My Orders', 'contact.php' => 'Contact'];
          $links += isset($_SESSION['username']) ? ['account.php' => 'My Account'] : ['login.php' => 'Log In', 'register.php' => 'Register'];
          if (is_admin()) $links['admin.php'] = 'Admin';
          foreach ($links as $href => $label): ?>
          <li<?= $href === $page ? ' class="active"' : '' ?>><a href="<?= $href ?>"><?= $label ?></a></li>
          <?php endforeach; ?>
          <?php if (isset($_SESSION['username'])): ?>
          <li class="has-form"><form method="POST" action="logout.php"><?= csrf_field() ?><button class="button">Log Out</button></form></li>
          <?php endif; ?>
        </ul>
      </section>
    </nav>
    <main class="row" style="margin-top:30px;">
      <div class="small-12 columns">
        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert-box" role="status"><?= e($_SESSION['flash']) ?></div>
        <?php unset($_SESSION['flash']); endif; ?>
