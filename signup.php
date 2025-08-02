<?php
require 'includes/db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];
    $interest = $_POST['interest'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (!$name || !$email || !$role || !$interest || !$password) {
        $errors[] = "Please fill all required fields.";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Passwords do not match.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, role, interest, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $role, $interest, $hash]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
   <style>
    /* Reset and base styles */
•⁠  ⁠{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to bottom right, #1e3c72, #2a5298); /* Modern blue gradient */
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  padding: 20px;
}

/* Container box */
form {
  background-color: rgba(0, 0, 0, 0.6);
  padding: 30px 25px;
  border-radius: 10px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
  text-align: center;
}

/* Heading */
h2 {
  margin-bottom: 20px;
  font-size: 24px;
}

/* Labels and Inputs */
label {
  display: block;
  text-align: left;
  margin-top: 15px;
  font-size: 14px;
}

input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border-radius: 6px;
  border: none;
  font-size: 14px;
  background-color: #fff;
  color: #000;
}

input:focus {
  outline: 2px solid #00ffff;
}

/* Error messages */
.errors {
  background-color: #ff4c4c;
  color: white;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 6px;
  font-size: 14px;
  text-align: left;
}

/* Submit button */
button {
  margin-top: 25px;
  width: 100%;
  padding: 12px;
  background-color: #00cc66;
  color: white;
  border: none;
  font-size: 16px;
  font-weight: bold;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #00994d;
}

/* Sign up link */
p {
  margin-top: 15px;
  font-size: 14px;
}

a {
  color: #00ffff;
  text-decoration: none;
  font-weight: bold;
}

a:hover {
  text-decoration: underline;
}
   </style>
</head>
<body>
<h2>Sign Up</h2>
<?php if($errors): ?>
    <div class="errors">
        <?php foreach ($errors as $e): ?>
            <p><?=htmlspecialchars($e)?></p>
        <?php endforeach;?>
    </div>
<?php endif; ?>
<form method="post">
    <label>Name*</label><br>
    <input type="text" name="name" required><br>

    <label>Email*</label><br>
    <input type="email" name="email" required><br>

    <label>Phone</label><br>
    <input type="text" name="phone"><br>

    <label>Role*</label><br>
    <select name="role" required>
        <option value="user">User</option>
        <option value="agent">Agent</option>
    </select><br>

    <label>Interest*</label><br>
    <select name="interest" required>
        <option value="technology">Technology</option>
        <option value="finance">Finance</option>
        <option value="education">Education</option>
        <option value="health">Health</option>
    </select><br>

    <label>Password*</label><br>
    <input type="password" name="password" required><br>

    <label>Confirm Password*</label><br>
    <input type="password" name="password_confirm" required><br><br>

    <button type="submit">Sign Up</button>
</form>
<p>Already have account? <a href="signin.php">Sign In</a></p>
</body>
</html>