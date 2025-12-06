<?php
include('connection.php');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (!isset($_GET['id'])) {
    header('Location: question_list.php');
    exit;
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $option_a = mysqli_real_escape_string($conn, $_POST['option_a']);
    $option_b = mysqli_real_escape_string($conn, $_POST['option_b']);
    $option_c = mysqli_real_escape_string($conn, $_POST['option_c']);
    $option_d = mysqli_real_escape_string($conn, $_POST['option_d']);
    $answer = mysqli_real_escape_string($conn, $_POST['answer']);

    if (empty($question) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($answer)) {
        $error = "Please fill in all fields.";
    } 
       else {
        $sql = "UPDATE questions SET 
            question = '$question',
            option_a = '$option_a',
            option_b = '$option_b',
            option_c = '$option_c',
            option_d = '$option_d',
            answer = '$answer'
            WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            $success = "Question updated successfully.";
            header("Location: question_list.php");
            exit;
        } else {
            $error = "Error updating record: " . mysqli_error($conn);
        }
    }
}

$sql = "SELECT * FROM questions WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Question not found.");
}

$row = mysqli_fetch_assoc($result);

?>

<html>
<head>
    <meta charset="UTF-8" />
    <title>Edit Question</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #4da6ff;
            margin: 0; padding: 0;
        }
        .container {
            background: #b3d9ff;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 3px solid black;
            border-radius: 5px;
        }
        h1 {
            text-align: center;
            color: black;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: black;
        }
        input[type="text"], select {
            width: 100%;
            padding: 7px;
            font-size: 16px;
            margin-top: 5px;
            border-radius: 3px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            background-color: black;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 3px;
        }
        button:hover {
            background-color: #333;
        }
        .message {
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
        }
        a.back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: black;
            text-size:50px;
            font-weight: bold;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Question</h1>

    <?php if (!empty($error)): ?>
        <div class="message error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="question">Question:</label>
        <input type="text" id="question" name="question" value="<?=htmlspecialchars($row['question'])?>" required />

        <label for="option_a">Option a:</label>
        <input type="text" id="option_a" name="option_a" value="<?=htmlspecialchars($row['option_a'])?>" required />

        <label for="option_b">Option b:</label>
        <input type="text" id="option_b" name="option_b" value="<?=htmlspecialchars($row['option_b'])?>" required />

        <label for="option_c">Option c:</label>
        <input type="text" id="option_c" name="option_c" value="<?=htmlspecialchars($row['option_c'])?>" required />

        <label for="option_d">Option d:</label>
        <input type="text" id="option_d" name="option_d" value="<?=htmlspecialchars($row['option_d'])?>" required />

        <label for="answer">Answer (a/b/c/d):</label>
        <select id="answer" name="answer" required>
            <option value="">--Select correct answer--</option>
            <option value="a" <?=($row['answer']=='a' ? 'selected' : '')?>>a</option>
            <option value="b" <?=($row['answer']=='b' ? 'selected' : '')?>>b</option>
            <option value="c" <?=($row['answer']=='c' ? 'selected' : '')?>>c</option>
            <option value="d" <?=($row['answer']=='d' ? 'selected' : '')?>>d</option>
        </select>
        <button type="submit">Update Question</button>
    </form>
    <a href="question_list.php" class="back-link">← Back to Question List</a>
</div>
</body>
</html>
