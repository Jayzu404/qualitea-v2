<?php

class Sanitizer {
  /**
   * remove HTML and PHP tags, and unnecessary white spaces
   */
  public static function string(string $input): string
  {
    return trim(strip_tags($input));
  }

  /**
   * lower casing email and remove unnecessary white spaces
   */
  public static function email(string $email):string
  {
    return trim(strtolower($email));
  }
}