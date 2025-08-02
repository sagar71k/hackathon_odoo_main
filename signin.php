<?php
require 'includes/db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();
    } else {
        $errors[] = "Invalid email or password";
    }
}
?>
<!-- ------------------------------------------------------------------- -->
<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
   <style>
    /* * Reset and base styles * */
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
  text-align:center;
}

.form-container {
  background-color: rgba(0, 0, 0, 0.6);
  padding: 30px 25px;
  border-radius: 10px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
  text-align: center;
}

form {
  text-align: left;
  margin-top: 20px;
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
<h2>Sign In</h2>
<?php if($errors): ?>
    <div class="errors">
        <?php foreach ($errors as $e): ?>
            <p><?=htmlspecialchars($e)?></p>
        <?php endforeach;?>
    </div>
<?php endif; ?>
<form method="post">
    <label>Email</label><br>
    <input type="email" name="email" required><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Sign In</button>
</form>
<p>No account? <a href="signup.php">Sign Up</a></p>
</body>
</html>