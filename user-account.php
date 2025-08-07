<?php
session_start();
require_once 'dbconnect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Registration
    if (isset($_POST['signup'])) {
        $name = trim($_POST['name']);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        // Validation
        if (empty($name)) $errors['name'] = 'Name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email format';
        if (strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters';
        if ($password !== $confirmPassword) $errors['confirm_password'] = 'Passwords do not match';

        // Check if email is already registered
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) $errors['user_exist'] = 'Email is already registered';

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: register.php');
            exit();
        }

        // Register user
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, NOW())");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);

        $_SESSION['success'] = 'Account created successfully. Please log in.';
        header('Location: index.php');
        exit();
    }

    // Handle Login
    if (isset($_POST['signin'])) {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
    
        // Validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        if (empty($password)) {
            $errors['password'] = 'Password cannot be empty';
        }
    
        // Stop if there are errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: index.php');
            exit();
        }
    
        // Authenticate user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
    
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Prevent session fixation attacks
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'created_at' => $user['created_at']
            ];
    
            header('Location: home.php'); // Redirect to a home/dashboard page
            exit();
        } else {
            $errors['login'] = 'Invalid email or password';
            $_SESSION['errors'] = $errors;
            header('Location: index.php');
            exit();
        }
    }
    
}
?>
