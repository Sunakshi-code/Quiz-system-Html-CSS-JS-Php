<html>
<head>
    <meta charset="UTF-8">
    <title>Quiz Rules</title>
    <style>
        body {
            font-family: Times New Roman;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }
        .quiz-container {
            background-color: b3c9c9;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 600px;
        }
        h1 {
            font-size: 38px;
            margin-bottom: 20px;
        }
        .rules-list {
            text-align: left;
            margin: 10px 0;
        }
        .rules-list li {
            margin: 5px 0;
            font-size: 22px;
        }
        .button-row{
             display:flex;
             gap:350px;
             margin-top:10px;
        }
        button.start {
            padding: 19px 18px;
            margin: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px; cursor: pointer; }
        button.exit {
             padding: 19px 18px;  margin: 10px;
            background-color: #f44336;
            border:none;
             border-radius: 4px; cursor: pointer;
        }
        button:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="quiz-container">
        <h1>Some Rules Of This Quiz</h1><br>
        <ul class="rules-list">
            <li> There is no negative marking</li><br>
            <li> 1 mark for each correct answer</li><br>
            <li> There are a total of 10 questions</li><br>
            <li> The questions cover the basics of HTML, CSS, & JavaScript</li><br>
            <li> Every quiz question will default to having a 15-second timer</li><br>
            <li> Don’t press BACK or REFRESH THE PAGE. It will kill your time and all progress will be lost.</li><br>
        </ul>
        <div class="button-row">
        <button class="start"onclick="startQuiz()">Start Quiz</button>
        <button class="exit" onclick="exitQuiz()">Exit</button>
        </div>
    </div>
    <script>
        function startQuiz() {
            window.location.href = 'https://bhuvnesh.online/questions.php';
        }
        function exitQuiz() {
            window.close();
        }
    </script>
</body>
</html>
