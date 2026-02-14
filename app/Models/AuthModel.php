<?php
require_once dirname(__DIR__) . '/config/Database.php';

class AuthModel {
  private $db;

  public function __construct()
  {
    $this->db = Database::getConnection();
  }

  /**
   * store user data in database
   */
  public function store(string $username, string $email, string $password): array
  {
    try {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $query = "INSERT INTO admins (username, email, password) VALUES (:username, :email, :hashedPassword)";
      $stmt = $this->db->prepare($query);
      $stmt->execute([
        ':username'       => $username,
        ':email'          => $email,
        ':hashedPassword' => $hashedPassword
      ]);

      if ($stmt->rowCount() !== 1) {
          throw new Exception('Admin account insertion failed');
      }

      $id = $this->db->lastInsertId();
      return ['success' => true, 'message' => 'Account created successfully', 'id' => $id];
    }
    catch (Exception $e) {
      error_log('AuthModel::store error - ' . $e->getMessage());
      return ['success' => false, 'message' => 'Unable to create account at this time.'];
    }
  }
}