<?php
include 'config.php';
require_post();
$_SESSION = [];
session_regenerate_id(true);
redirect('index.php');
