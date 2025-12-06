<?php
include('connection.php'); 
$sql = "SELECT email, name, score FROM score ORDER BY score DESC";
$result = $conn->query($sql);
?>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
     body {
        background-color: #4da6ff;
        font-family: Arial, sans-serif;
        padding: 0;
        margin:0;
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
        font-size: 28px;
     }
     h2 {
        color: black;
        margin-left: 200px; 
        font-size: 40px;
     }
     table {
        width: 50%;
        margin: 20px auto;
        border-collapse: collapse;
        background-color: #99ccff;
        border: 3px solid black;
     }
     th, td {
        border: 2px solid black;
        padding: 12px 15px;
        text-align: center;
     }
     th {
        background-color: white;
        color: black;
     }
     th:first-child,
     td:first-child {
        font-size: 18px;
        font-weight: bold;
     }
  </style>
</head>
<body>
  <div class="header">
    <h1>ADMIN DASHBOARD</h1>
  </div>
  <h2>Scoreboard</h2>
  <table>
    <tr>
      <th>Email_Id</th>
      <th>Name</th>
      <th>Score</th>
    </tr>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['score']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="3">No scores found</td>
      </tr>
    <?php endif; ?>
  </table>
</body>
</html>
<?php
$conn->close();
?>

