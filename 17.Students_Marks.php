<?php
$error = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $rawName = $_POST['name'] ?? '';
  $rawMarks = $_POST['marks'] ?? [];
  if (!is_string($rawName) || trim($rawName) === '' || !is_array($rawMarks) || count($rawMarks) !== 5 || array_keys($rawMarks) !== range(0, 4) ||
      count(array_filter($rawMarks, function ($mark) {
        return (is_string($mark) || is_int($mark)) && filter_var($mark, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]) !== false;
      })) !== 5) {
    $error = 'Enter a name and exactly five integer marks from 0 to 100.';
  } else {
    $rawName = trim($rawName);
    $name = htmlspecialchars($rawName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $marks = array_map('intval', $rawMarks);
    $total = array_sum($marks);
    $avg = $total / 5;
    $upper = htmlspecialchars((function_exists('mb_strtoupper') ? mb_strtoupper($rawName, 'UTF-8') : strtoupper($rawName)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $len = function_exists('mb_strlen') ? mb_strlen($rawName, 'UTF-8') : preg_match_all('/./us', $rawName);
    if ($len === false) { $len = strlen($rawName); }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Marks</title>

<style>
  body {
    font-family: Arial;
    background: #f0f4f8;
    padding: clamp(12px, 4vw, 30px);
  }

  .box {
    background: white;
    max-width: 480px;
    margin: auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
  }

  h2 {
    color: #2c3e50;
    text-align: center;
  }

  label {
    display: block;
    margin: 8px 0 4px;
    font-weight: bold;
  }

  input[type=text],
  input[type=number] {
    box-sizing: border-box;
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 10px;
  }

  button {
    width: 100%;
    padding: 10px;
    background: #8e44ad;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
  }

  .result {
    background: #f0e6ff;
    border-left: 4px solid #8e44ad;
    padding: 16px;
    border-radius: 8px;
    margin-top: 20px;
  }

  .result p {
    margin: 6px 0;
  }
</style>

</head>

<body>

<div class="box">

  <h2>Student Marks Entry</h2>

  <form method="POST" aria-describedby="marks-help">
    <p id="marks-help">Enter five whole-number marks from 0 to 100.</p>

    <label for="student-name">Student Name</label>
    <input id="student-name" type="text" name="name" placeholder="Enter name" required>

    <label for="mark-1">Subject 1 Marks</label>
    <input id="mark-1" type="number" name="marks[]" min="0" max="100" step="1" required>

    <label for="mark-2">Subject 2 Marks</label>
    <input id="mark-2" type="number" name="marks[]" min="0" max="100" step="1" required>

    <label for="mark-3">Subject 3 Marks</label>
    <input id="mark-3" type="number" name="marks[]" min="0" max="100" step="1" required>

    <label for="mark-4">Subject 4 Marks</label>
    <input id="mark-4" type="number" name="marks[]" min="0" max="100" step="1" required>

    <label for="mark-5">Subject 5 Marks</label>
    <input id="mark-5" type="number" name="marks[]" min="0" max="100" step="1" required>

    <button type="submit">Calculate</button>

  </form>

  <?php if ($error !== null): ?>
  <p role="alert"><?= $error ?></p>
  <?php elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'): ?>

  <div class="result">
    <h3>Results for <?= $name ?></h3>

    <p><b>Name (Uppercase):</b> <?= $upper ?></p>

    <p><b>Name Length:</b> <?= $len ?> characters</p>

    <p><b>Total Marks:</b> <?= $total ?> / 500</p>

    <p><b>Average:</b> <?= number_format($avg, 2) ?></p>
  </div>

  <?php endif; ?>

</div>

</body>
</html>
