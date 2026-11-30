<?php
/**
 * CaptSri - Admin Logout
 */
require_once '../includes/auth.php';
Auth::logout();
redirect(SITE_URL . '/admin/login.php');
