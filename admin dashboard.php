<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #4da6ff;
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
    .dashboard {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-top: 60px;
      flex-wrap: wrap;
    }
    .btn {
      padding: 20px 30px;
      font-size: 16px;
      font-weight: bold;
      color: blue;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      background-image: linear-gradient(to right, orange, yellow);
      transition: transform 0.2s;
    }
    .btn:nth-child(3),
    .btn:nth-child(4) {
      background-image: linear-gradient(to right, pink, orange);
    }
    .btn:hover {
      transform: scale(1.05);
    }
</style>
</head>
<body>
  <div class="header">
    <h1>ADMIN DASHBOARD</h1>
  </div>
  <div class="dashboard">
    <button class="btn"onclick="window.location.href='question_list.php'">View/Delete questions</button>
    <button class="btn"onclick="window.location.href='add_question.php'">Add question</button>
    <button class="btn"onclick="window.location.href='registered_students.php'">Registered students</button>
    <button class="btn"onclick="window.location.href='scoreboard.php'">Score board</button>
  </div>
</body>
</html>
