<?php
// logout.php - Session destruction and redirect
require_once 'auth.php';

logout();

header('Location: login.php?logged_out=1');
exit;
?>
