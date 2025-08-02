<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

if (isAgent()) {
    // Agents cannot post questions
    header("Location: index.php");
    exit();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question']);
    $question_detail = trim($_POST['question_detail']);
    $category = $_POST['category'];

    if (!$question || !$question_detail || !$category) {
        $errors[] = "Please fill all fields";
    }
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO questions (user_id, question, question_detail, category) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $question, $question_detail, $category]);
        header("Location: index.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Post a Question</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Post a New Question</h1>
<p><a href="index.php">Home</a> | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>

<?php if($errors): ?>
    <div class="errors">
        <?php foreach ($errors as $e): ?>
            <p><?=htmlspecialchars($e)?></p>
        <?php endforeach;?>
    </div>
<?php endif; ?>

<form method="post">
    <label>Question</label><br>
    <input type="text" name="question" required><br>

    <label>Question in Detail</label><br>
    <textarea name="question_detail" rows="5" cols="40" required></textarea><br>

    <label>Category</label><br>
    <select name="category" required>
        <option value="technology">Technology</option>
        <option value="finance">Finance</option>
        <option value="education">Education</option>
        <option value="health">Health</option>
    </select><br><br>

    <button type="submit">Post Question</button>
</form>
</body>
</html>
