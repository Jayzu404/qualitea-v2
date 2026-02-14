<?php

class Validator {
  public static function password(string $password): array
  {
    $error = [];

    if (strlen($password) < 8) {
      $error['password'] = 'Password must be atleast 8 characters long';
      return $error;
    }

    if (!preg_match('/[A-Z]/', $password)) {
      $error['password'] = 'Password must contain at least one uppercase letter.';
      return $error;
    }

    if (!preg_match('/[a-z]/', $password)) {
      $error['password'] = 'Password must contain at least one lowercase letter.';
      return $error;
    }

    if (!preg_match('/\d/', $password)) {
      $error['password'] = 'Password must contain at least one number.';
      return $error;
    }

    if (!preg_match('/[\W_]/', $password)) {
      $error['password'] = 'Password must contain at least one special character.';
      return $error;
    }

    return $error;
  }
}  