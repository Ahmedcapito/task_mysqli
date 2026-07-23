<?php
// Include this file at the very top of every protected page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}
