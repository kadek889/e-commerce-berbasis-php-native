<?php
/**
 * Admin Logout - LokFash
 */
session_start();
session_destroy();

header("Location: login.php");
exit();
?>
