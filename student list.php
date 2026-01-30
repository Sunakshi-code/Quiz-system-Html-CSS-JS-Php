<?php 
include('connection.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['delete'])) {
    $email = trim($_POST['email']);
    if (empty($email)) {
        die("Email not provided.");
    }
    $stmt = $conn->prepare("DELETE FROM Users WHERE Email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();
    header("Location: registered_students.php");
    exit();
}
$sql = "SELECT first_name, Email_id, Password FROM Users";
$result = $conn->query($sql);
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            background-color: #4da6ff;
            font-family: Arial, sans-serif;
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
            margin: 0px;
            font-size: 30px;
        }
        h2 {
            color: black;
            margin: 40px;
            font-size: 30px;  
        }
        table {
            width: 60%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #b1d4f6;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border: 2px solid black;
        }
        th {
            background-color: #e6f2ff;
            font-weight: bold;
            font-size: 20px;
        }
        td {
            font-size: 18px;
        }
        .delete-btn {
            background-color: orange;
            color: white;
            border: none;
            padding: 5px 10px;
            font-weight: bold;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: red;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
    </div>
    <h2>Registered Students</h2>
    <table>
        <thead>
            <tr>
                <th>Serial No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0):
                $serial = 1;
                while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $serial ?></td>
                <td><?= htmlspecialchars($row['first_name']) ?></td>
                <td><?= htmlspecialchars($row['Email_id']) ?></td>
                <td><?= htmlspecialchars($row['Password']) ?></td>
                <td>
                    <form method="POST" action="registered_students.php" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($row['Email_id']) ?>">
                        <button type="submit" class="delete-btn" name="delete">DELETE</button>
                    </form>
                </td>
            </tr>
            <?php
                $serial++;
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="5">No users found</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$conn->close();
?>
