<?php
// admin/logout.php
require_once __DIR__ . '/../includes/functions.php';

session_unset();
session_destroy();

header("Location: index.php?logged_out=1");
exit();
?>