<?php
$admin_email = "admin@quiz.com";
$admin_password = "admin123";
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$error = '';
$isSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isSubmitted) {
    if (!empty($email) && !empty($password)) {
        if ($email === $admin_email && $password === $admin_password) {
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Username or password');</script>";
        }
    }	
}
?>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
      background-color: #4da6ff;
      font-family: Arial, sans-serif;
    }
     .login-container {
      width: 350px;
      height:280px;
      margin: 100px auto;    
      padding: 20px;
      background:  #b1d4f6;
      border-radius: 9px; 
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
     .error-message {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 13px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .button-group{
        display:flex;
        justify-content:space-between;
        gap:50px;
    }
    button {
      flex:1;
      padding: 10px;
      background: #007BFF;
      border: none;
      color: white;
      cursor: pointer;
    }
    .login-btn{
        background:#007BFF;
    }
    .login-btn:hover {
      background: #0056b3;
    }
    .cancel-btn{
        background:#6c757d;
    }
    .cancel-btn:hover{
        background:#5a6268;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h1>Admin Login</h1>
    <?php if (!empty($error) && $isSubmitted): ?>
      <p class="error-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="" method="POST">
     <input type="text" name="email" placeholder="Admin E-mail"required><br>
      <input type="password" name="password" placeholder="Password" required><br><br>
      <div class="button-group">
      <button type="submit"class="login-btn">Login</button>
      <button type="reset"class="cancel-btn">Cancel</button>
      </div> 
      </form>  
  </div>
</body>
</html>
