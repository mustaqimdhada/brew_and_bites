<?php
// php/admin/logout.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only unset admin-specific session keys
unset($_SESSION['admin_id'], $_SESSION['admin_name']);

// Optional: fully destroy session if admin area uses a separate session or you want a hard reset
// session_unset();
// session_destroy();

header("Location: login.php");
exit;
