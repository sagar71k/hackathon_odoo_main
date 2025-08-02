<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

// Questions count by category
$stmt = $pdo->prepare("SELECT category, COUNT(*) as cnt FROM questions GROUP BY category");
$stmt->execute();
$questions_data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // category => count

// Answers count by category requires join question->answer via question_id->category
$stmt = $pdo->prepare("
    SELECT q.category, COUNT(a.id) as cnt 
    FROM answers a 
    JOIN questions q ON a.question_id = q.id 
    GROUP BY q.category
");
$stmt->execute();
$answers_data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$categories = ['technology', 'finance', 'education', 'health'];

$questions_count = [];
$answers_count = [];
foreach ($categories as $cat) {
    $questions_count[] = (int)($questions_data[$cat] ?? 0);
    $answers_count[] = (int)($answers_data[$cat] ?? 0);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h1>Dashboard</h1>
<p><a href="index.php">Home</a> | <a href="issue.php">Post Question</a> | <a href="logout.php">Logout</a></p>

<h2>Questions Asked by Category</h2>
<canvas id="questionsChart" width="400" height="200"></canvas>

<h2>Answers Provided by Category</h2>
<canvas id="answersChart" width="400" height="200"></canvas>

<script>
    const categories = <?=json_encode(array_map('ucfirst', $categories))?>;
    const questionsCount = <?=json_encode($questions_count)?>;
    const answersCount = <?=json_encode($answers_count)?>;

    const ctx1 = document.getElementById('questionsChart').getContext('2d');
    const questionsChart = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [{
                label: 'Questions Asked',
                data: questionsCount,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } }
        }
    });

    const ctx2 = document.getElementById('answersChart').getContext('2d');
    const answersChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [{
                label: 'Answers Provided',
                data: answersCount,
                backgroundColor: 'rgba(75, 192, 192, 0.6)'
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
</body>
</html>
