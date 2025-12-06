<?php
include('connection.php');
if (isset($_POST['submit'])) {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];
    $pwd = $_POST['password'];
    $cpwd = $_POST['confirm_password'];
    if ($pwd === $cpwd) {
        $stmt = $conn->prepare("INSERT INTO Users (First_name, Last_name, Email_id, Password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fname, $lname, $email, $pwd);
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!');</script>";
            echo "<script>window.location.href='https://bhuvnesh.online/login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Passwords do not match.');</script>";
    }
}
?>
<html>
<head>
<meta charset="UTF-8">
    <style>
    body {
        background: url(quiz-bg.png);
        background-size: cover;
    }
    .form-group {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .container {
        text-align: center;
        margin-bottom: 40px;
    }
    .form-group label {
        width: 100px;
        margin-right: 10px;
        font-weight: bold;
        font-size: 20px;
    }
    .form-group input {
        flex: 1;
        padding: 8px;
        font-size: 14px;
    }
    form {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        border: 4px solid #ccc;
        border-radius: 20px;
        background-color: #b3c9c9;
    }
    .button-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 15px;
    }
    button {
        width: 30%;
        padding: 10px;  font-size: 18px; cursor: pointer;
        background-color: #007BFF;
        color: #fff;  border-radius: 4px;
        border: none;
    }
    button:hover {
        background-color: #0056b3;
    }
    .login-link {
        text-align: center;
        margin-top: 30px;
        font-size: 22px;
    }
    .login-link a {
        color: #0000FF;
        text-decoration: none;
    }
    .login-link a:hover {
        text-decoration: underline;
    }
    </style>
</head>
<body>
    <form action="#" method="POST">
        <div class="container">
            <h1>Create an account</h1>
        </div>
        <div class="form-group">
            <label for="firstname">First name:</label>
            <input type="text" id="firstname" name="firstname" required>
        </div>
        <div class="form-group">
            <label for="lastname">Last name:</label>
            <input type="text" id="lastname" name="lastname" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
       </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div class="button-container">
            <button type="submit" name="submit">Sign Up</button>
        </div>
        <div class="login-link">
            Already have an account? <a href="http://bhuvnesh.online/login.php">Login</a>
        </div>
    </form>
</body>
</html>
