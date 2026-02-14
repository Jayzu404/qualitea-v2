<?php
if (session_status() === PHP_SESSION_NONE ) {
  session_start();
}

if (empty($_SESSION['is_logged_in']) && empty($_SESSION['admin_id'])) {
  header();
}