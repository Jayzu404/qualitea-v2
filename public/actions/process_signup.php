<?php
require_once dirname(__DIR__, 2) . '/app/Controllers/AuthController.php';

$authController = new AuthController();
$authController->signup();  