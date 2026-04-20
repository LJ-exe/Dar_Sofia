<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: login-signup.php");
    exit;
}
?>