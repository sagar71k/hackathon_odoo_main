<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

$stmt = $pdo->prepare("SELECT q.id, q.question, q.category, q.created_at, u.name FROM questions q JOIN users u ON q.user_id = u.id ORDER BY q.created_at DESC");
$stmt->execute();
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - Questions</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Welcome, <?=htmlspecialchars($_SESSION['name'])?> (<?=htmlspecialchars($_SESSION['role'])?>)</h1>
<p><a href="issue.php">Post a Question</a> | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>

<h2>All Questions</h2>
<?php if (count($questions) === 0): ?>
    <p>No questions posted yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($questions as $q): ?>
            <li>
                <a href="question.php?id=<?=$q['id']?>"><?=htmlspecialchars($q['question'])?></a> 
                <small>(Category: <?=htmlspecialchars($q['category'])?>, Posted by <?=htmlspecialchars($q['name'])?> on <?=$q['created_at']?>)</small>
            </li>
        <?php endforeach;?>
    </ul>
<?php endif; ?>
</body>
</html>
