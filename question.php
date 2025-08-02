<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

$question_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$question_id) {
    header("Location: index.php");
    exit();
}

// Fetch question and user info
$stmt = $pdo->prepare("SELECT q.*, u.name FROM questions q JOIN users u ON q.user_id=u.id WHERE q.id=?");
$stmt->execute([$question_id]);
$question = $stmt->fetch();
if (!$question) {
    die('Question not found');
}

// Handle answer post (agents only)
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAgent()) {
    $answer_text = trim($_POST['answer']);
    if (!$answer_text) {
        $errors[] = "Answer cannot be empty";
    } else {
        $stmt = $pdo->prepare("INSERT INTO answers (question_id, agent_id, answer) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $_SESSION['user_id'], $answer_text]);
        header("Location: question.php?id=$question_id");
        exit();
    }
}

// Fetch answers
$stmt = $pdo->prepare("SELECT a.answer, a.created_at, u.name FROM answers a JOIN users u ON a.agent_id = u.id WHERE a.question_id=? ORDER BY a.created_at DESC");
$stmt->execute([$question_id]);
$answers = $stmt->fetchAll();

?>
------------------------------------------------------------------
<!DOCTYPE html>
<html>
<head>
    <title>Question Detail</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1><?=htmlspecialchars($question['question'])?></h1>
<p><strong>Details:</strong> <?=nl2br(htmlspecialchars($question['question_detail']))?></p>
<p><strong>Category:</strong> <?=htmlspecialchars($question['category'])?></p>
<p><strong>Asked By:</strong> <?=htmlspecialchars($question['name'])?> on <?=$question['created_at']?></p>
<p><a href="index.php">Back to Home</a> | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>

<h2>Answers</h2>
<?php if (!$answers): ?>
    <p>No answers yet.</p>
<?php else: ?>
    <ul>
    <?php foreach ($answers as $ans): ?>
        <li>
            <p><?=nl2br(htmlspecialchars($ans['answer']))?></p>
            <small>By <?=htmlspecialchars($ans['name'])?> on <?=$ans['created_at']?></small>
        </li>
    <?php endforeach;?>
    </ul>
<?php endif; ?>

<?php if (isAgent()): ?>
    <h3>Provide Answer</h3>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $e): ?>
                <p><?=htmlspecialchars($e)?></p>
            <?php endforeach;?>
        </div>
    <?php endif; ?>

    <form method="post">
        <textarea name="answer" rows="5" cols="50" required></textarea><br><br>
        <button type="submit">Submit Answer</button>
    </form>
<?php endif;?>

</body>
</html>
