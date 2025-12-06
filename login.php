<?php
session_start();
include('connection.php');
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pwd = $_POST['password'];
    $stmt = $conn->prepare("SELECT Password FROM Users WHERE Email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($Pwd);
        $stmt->fetch();
        if ($pwd===$Pwd) {
           
            $_SESSION['email'] = $email;
            echo "<script>alert('Login successful!');</script>";
            echo "<script>window.location.href = 'https://bhuvnesh.online/start_quiz.php';</script>";
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('Email not found.');</script>";
    }
    $stmt->close();
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:url(quiz-bg.png);
            background-size:cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color:rgba(255,255,255,0.5);
            padding: 30px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 380px;
        }
        .login-container h1 {
            text-align: center;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;  font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;  box-sizing: border-box;
            font-size: 14px;
        }
        .form-options {
            display: flex;  justify-content: space-between;
            align-items: center;  margin-bottom: 20px;
            font-size:20px;
        }
        .login-btn {
            width: 100%;
            padding: 8px;
            background-color: #007BFF;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login-btn:hover {
            background-color: #0056b3;
        }
        .signup-link {
            text-align: center; margin-top: 20px; font-size:20px;
        }
        .signup-link a {
            text-decoration: none;
            color: #00008B;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Login</h1>
        <form method="POST" action="#">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
            </div><br>
            <div class="form-options">
             
               <a href="forgot-password.php">Forgot password?</a>
            </div><br>
 <input type="submit" class="login-btn" name="submit" value="Login"><br>
            <div class="signup-link">
                Don't have an account? <a href="http://bhuvnesh.online/signup.php">SignUp</a>
            </div>
        </form>
    </div>
</body>
</html>
