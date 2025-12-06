<?php
include('connection.php');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM questions";
$result = mysqli_query($conn, $sql);
?>	
<html>
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard - List of Questions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #4da6ff;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: black;
            color: white;
            padding: 8px 20px;
            display: flex;
            justify-content: center;
        }
        .header h1 {
            margin: 0;
            font-size: 30px;
        }
        h2 {
            color: black;
            margin: 30px;
            font-size: 30px;
        }
        table {
            width: 85%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            background-color: #b3d9ff;
            border: 3px solid black;
        }
        th, td {
            border: 2px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #e6f2ff;
            font-weight: bold;
            font-size: 20px;
        }
        th:first-child, td:first-child {
            font-size: 18px;
            font-weight: bold;
        }
        .btn {
            padding: 5px 10px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            border-radius: 3px;
            text-decoration: none;
            color: white;
        }
        .action-buttons {
    display: flex;
    gap: 10px; 
    justify-content: center;
      }
        .delete-btn {
            background-color: orange;
        }
        .delete-btn:hover {
            background-color: red;
        }
        .edit-btn {
            background-color: #4CAF50;
            margin-left: 10px;
        }
        .edit-btn:hover {
            background-color: #357a38;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ADMIN DASHBOARD</h1>
    </div>
    <h2>List of questions</h2>
    <table id="questionsTable">
        <thead>
            <tr>
                <th>Question No.</th>
                <th>Questions</th>
                <th>a</th>
                <th>b</th>
                <th>c</th>
                <th>d</th>
                <th>Answer</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
    $count = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr id='row-" . $row['id'] . "'>";
        echo "<td>" . $count++ . "</td>";
        echo "<td>" . htmlspecialchars($row['question']) . "</td>";
        echo "<td>" . htmlspecialchars($row['option_a']) . "</td>";
        echo "<td>" . htmlspecialchars($row['option_b']) . "</td>";
        echo "<td>" . htmlspecialchars($row['option_c']) . "</td>";
        echo "<td>" . htmlspecialchars($row['option_d']) . "</td>";
        echo "<td>" . htmlspecialchars($row['answer']) . "</td>";
        echo "<td>
             <div class='action-buttons'>
               <button class='btn delete-btn' onclick='deleteQuestion(" . $row['id'] . ")'>DELETE</button>
               <a href='update_questions.php?id=" . $row['id'] . "' class='btn edit-btn'>EDIT</a>
            </div>
            </td>";
            "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No questions found.</td></tr>";
}
        mysqli_close($conn);
        ?>
        </tbody>
    </table>
<script>
function deleteQuestion(id) {
    if (!confirm('Are you sure you want to delete this question?')) {
        return;
    }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'delete_question.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        if (this.status == 200) {
            if (this.responseText.trim() === 'success') {
                var row = document.getElementById('row-' + id);
                if (row) {
                    row.parentNode.removeChild(row);
                }
                alert('Question deleted successfully.');
            } else {
                alert('Error deleting question: ' + this.responseText);
            }
        } else {
            alert('Request failed. Returned status of ' + this.status);
        }
    }
    xhr.send('id=' + encodeURIComponent(id));
}
</script>
</body>
</html>
