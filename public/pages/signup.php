<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/styles/signup.css">
  <title>Sign Up</title>
</head>
<body>
  <h1>Sign Up</h1>
  <form action="../actions/process_signup.php" method="POST">
    <label for="username">Username</label>
    <input type="username" name="username" id="username" required>
    <p class="error-msg">err</p>
    <br>
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>
    <p class="error-msg">err</p>
    <br>
    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>
    <p class="error-msg">err</p>
    <br>
    <button type="submit">Create Account</button>
  </form>
</body>
</html>