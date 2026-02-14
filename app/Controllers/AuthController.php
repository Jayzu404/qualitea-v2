<?php
require_once dirname(__DIR__) . '/Models/AuthModel.php';
require_once dirname(__DIR__) . '/Services/Sanitizer/Sanitizer.php';

class AuthController extends AuthModel {
  private $authModel;

  public function __construct()
  {
    $this->authModel = new AuthModel();
  }

  public function signup()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $this->startSession();

      $username = Sanitizer::string($_POST['username']);
      $email    = Sanitizer::email($_POST['email']);
      $password = $_POST['password'];

      //validate user data

      $result = $this->authModel->store($username, $email, $password);

      if ($result['success']) {
        // redirect to login page
        header("Location: ../pages/login.php");
        exit;
      } else {
        // redirect back to signup page
        header("Location: ../pages/signup.php");
        exit;   
      }
    }
  }

  private function startSession()
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }
}