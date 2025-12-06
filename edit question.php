<?php
include('connection.php');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    die("No question ID provided.");
}

$id = intval($_GET['id']);

// Fetch question details
$sql = "SELECT * FROM questions WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Question not found.");
}

$question = mysqli_fetch_assoc($result);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Edit Question</title>
</head>
<body>
    <h2>Edit Question</h2>

    <form action="update_question.php" method="post">
   <input type="hidden" name="id" value="<?= $question['id'] ?>"       />

        <label>Question:</label><br>
        <input type="text" name="question" value="<?= htmlspecialchars($question['question']) ?>" required><br><br>

        <label>Option A:</label><br>
        <input type="text" name="option_a" value="<?= htmlspecialchars($question['option_a']) ?>" required><br><br>

        <label>Option B:</label><br>
        <input type="text" name="option_b" value="<?= htmlspecialchars($question['option_b']) ?>" required><br><br>

        <label>Option C:</label><br>
        <input type="text" name="option_c" value="<?= htmlspecialchars($question['option_c']) ?>" required><br><br>

        <label>Option D:</label><br>
        <input type="text" name="option_d" value="<?= htmlspecialchars($question['option_d']) ?>" required><br><br>

        <label>Answer (a/b/c/d):</label><br>
        <input type="text" name="answer" value="<?= htmlspecialchars($question['answer']) ?>" maxlength="1" pattern="[abcd]" title="Enter a, b, c or d"required><br><br>
        <button type="submit">Update Question</button>
    </form>
    <br>
    <a href="questions_list.php">Back to list</a>
</body>
</html>
