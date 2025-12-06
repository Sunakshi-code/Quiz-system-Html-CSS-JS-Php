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
    .container {
      background-color: #3399cc;
      padding: 30px;
      height: 100vh;
    }
    h2{
      color:black;
      margin:20px;
      font-size:40px;
    }
    form{
      display:grid;
      grid-template-columns:150px 1fr;
      gap:15px 10px;
      max-width:600px;
      align-items:center;
      margin:50px;
    }
    label {
      color:#000;
      font-size: 18px;
    }
    input[type="text"], select {
      width: 100%;
      padding: 10px;
    }
    .button-row{
      grid-column:2 / 3;
      display:flex;
      justify-content:flea-start;
      gap:250px;
      margin-top:20px;
    }
    .submit-btn {
      background-color: orange;
      color: black;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      font-size: 16px;
    }
    .cancel-btn{
      background-color:orange;
      border:none;
      font-size:16px;
      padding:10px 20px;
      cursor:pointer;
    }
    .submit-btn:hover{
      background-color:blue;
    }
    .cancel-btn:hover{
      background-color:red;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>ADMIN DASHBOARD</h1>
  </div>
  <div class="container">
  <h2>Add Questions</h2>
    <form action="save.php" method="post">
      <label for="question_id">Question ID</label>
      <input type="text" id="question_id" name="question_id">
      <label for="question">Write the question</label>
      <input type="text" id="question"name="question">
      <label for="option_a">a</label>
      <input type="text"id="option_a" name="option_a">
      <label for="option_b">b</label>
      <input type="text"id="option-b" name="option_b">
      <label for="option_c">c</label>
      <input type="text"id="option_c" name="option_c">
      <label for="option_d">d</label>
      <input type="text"id="option-d" name="option_d">
      <label for="answer">Answer</label>
    <select id="answer" name="answer" required>
      <option value="" disabled selected>Select correct answer</option>
      <option value="a">a</option>
      <option value="b">b</option>
      <option value="c">c</option>
      <option value="d">d</option>
    </select>
      <div class="button-row">
      <button type="submit" class="submit-btn" name="submit">Submit</button>
      <button type="button" class="cancel-btn"onclick="window.location.reload();">cancel</button>
      </div> 
    </form>
  </div>
</body>
</html>
