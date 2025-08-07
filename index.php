<?php
session_start();
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register & Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container" id="signIn">
    <h1 class="form-title">Sign In</h1>
    <?php if (isset($errors['login'])): ?>
      <div class="error-main">
        <p><?= htmlspecialchars($errors['login']) ?></p>
      </div>
    <?php endif; ?>
    <form method="POST" action="user-account.php">
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <?php if (isset($errors['email'])): ?>
          <div class="error">
            <p><?= htmlspecialchars($errors['email']) ?></p>
          </div>
        <?php endif; ?>
      </div>
      <div class="input-group password">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" id="password" placeholder="Password" required>
        <i id="eye" class="fa fa-eye"></i>
        <?php if (isset($errors['password'])): ?>
          <div class="error">
            <p><?= htmlspecialchars($errors['password']) ?></p>
          </div>
        <?php endif; ?>
      </div>
      <p class="recover">
        <a href="#">Recover Password</a>
      </p>
      <input type="submit" class="btn" value="Sign In" name="signin">
    </form>
    <p class="or">----------or--------</p>
    <div class="icons">
      <i class="fab fa-google"></i>
      <i class="fab fa-facebook"></i>
    </div>
    <div class="links">
      <p>Don't have an account yet?</p>
      <a href="register.php">Sign Up</a>
    </div>
  </div>
  <script src="script.js"></script>
</body>

</html>
<?php
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="styles.css"> <!-- Optional CSS -->
</head>
<body>
    <div class="container">
        <h1>Welcome to the Website</h1>
        <p>This is the home page.</p>

        <!-- Admin Login Button -->
        <a href="admin_login.php" class="admin-login-button">Admin Login</a>
    </div>
</body>
</html>
