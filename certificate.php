<?php
include('connection.php');
$email = $_GET['email'] ?? null;
$name = "";
$topic = "WEB DEVELOPMENT";
$score = "10/10";
if ($email) {
    $stmt = $conn->prepare("SELECT name FROM score WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($name);
    $stmt->fetch();
    $stmt->close();
}
$conn->close();
?>
<html>
<head>
  <meta charset="UTF-8">
  <title>Certificate of Completion</title>
  <style>
    body {
      font-family: 'Georgia', serif;
      background-color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }
    .certificate {
      width: 780px;
      height: 400px;
      border: 10px solid #f0c400;
      padding: 30px;
      text-align: center;
      position: relative;
    }
    .certificate h1 {
      color: #4b0055;
      font-size: 40px;
      margin-top: 0;
    }
    .content {
      font-size: 29px;
      margin-top: 40px;
      padding: 0 40px;
    }
    .content span {
      font-weight: bold;
      font-style: italic;
    }
    .signature {
      position: absolute;
      bottom: 15px;
      width: 100%;
      display: flex;
      justify-content: center;
      flex-direction: column;
      align-items: center;
      font-size: 25px;
    }
    .line {
      border-top:1px solid #000;
      width:200px;
      margin-bottom:5px;
    }
    .ribbon {
      position: absolute;
      left: 30px;
      top: 10px;
      width: 90px;
      height:170px;
    }
  </style>
</head>
<body>
  <div class="certificate" id="certificate">
    <img src="ribbon-image.png" class="ribbon" alt="Ribbon">
    <h1>Certificate of Completion</h1><br>
    <div class="content">
      This is to certify that <span id="name"><?= htmlspecialchars($name) ?></span> has<br>
      successfully completed the Online Quiz on the topic<br>
      <span id="topic"><?= htmlspecialchars($topic) ?></span> and has secured <span id="score"><?= htmlspecialchars($score) ?></span>.
    </div>
    <div class="signature">
      <div class="line"></div>
      <div alt="Signature"></div>
      <strong>Director</strong>
    </div>
  </div>
</body>
</html>
