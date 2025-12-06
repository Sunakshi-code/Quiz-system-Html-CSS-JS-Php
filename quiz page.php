<?php
include('connection.php');
if (isset($_GET['json'])) {
    header('Content-Type: application/json');
    if (!$conn) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit;
    }
   $query = "SELECT id, question, option_a, option_b, option_c, option_d, answer FROM questions ORDER BY id ASC";
    $result = $conn->query($query);
    $questions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $questions[] = [
                'id' => (int)$row['id'],
                'q' => $row['question'],
                'options' => [
                    $row['option_a'],
                    $row['option_b'],
                    $row['option_c'],
                    $row['option_d']
                ],
               'correct' => array_search(strtolower($row['answer']), ['a', 'b', 'c', 'd'])      
            ];
        }
        echo json_encode($questions, JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'No questions found']);
    }
    $conn->close();
    exit;  
}
?>
<html>
<head>
  <meta charset="UTF-8">
  <title>Quiz Questions</title>
  <style>
    body {
      font-family: Georgia;
      background: #f0f0f0;
      padding: 20px;
    }
    .quiz, #userInfoForm {
      background: linear-gradient(45deg, cyan, magenta);
      padding: 25px;
      max-width: 500px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px #888;
    }
    #timer {
      position: absolute;
      top: 15px;
      right: 25px;
      background: white;
      color: black;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      border: 2px solid #333;
    }
    label {
      display: block;
      margin: 10px 0;
      font-size: 18px;
    }
    input[type="email"], input[type="text"] {
      width: 95%;
      padding: 8px;
      margin-top: 5px;
    }
    button {
      padding: 10px 15px;
      font-size: 16px;
      cursor: pointer;
      background-color: #46a649;
      color: white;
      border: none;
    }
    button:hover {
      background-color: #7fbbe9;
    }
     .button-container {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }
    .end-buttons {
      text-align: center;
      margin-top: 20px;
    }
    .end-buttons button {
      margin: 5px;
    }
  </style>
</head>
<body>
<form id="userInfoForm">
  <h2>Enter Your Info to Start Quiz</h2>
  <label>Email:
    <input type="email" id="email" required>
  </label>
  <label>Name:
    <input type="text" id="name" required>
  </label>
  <button type="submit">Start Quiz</button>
</form>
<div class="quiz" id="quizBox" style="display:none; position:relative;">
  <div id="timer">15</div>
  <h2 id="question">Question</h2>
  <form id="quizForm">
    <div id="options"></div>
    <p id="feedback"></p>
    <div class="button-container">
      <button type="button" onclick="submitAnswer()">Submit</button>
      <button type="button" onclick="nextQuestion()">Next or Skip</button>
    </div>
  </form>
</div>
<script>
  let current = 0;
  let score = 0;
  let timer;
  let timeLeft = 15;
  let answered = false;
   document.getElementById("userInfoForm").addEventListener("submit", function(e) {
    e.preventDefault();
      fetch('questions.php?json=1')
      .then(response => response.json())
      .then(data => {
        if (data.error) {
          alert("Error loading questions: " + data.error);
          return;
        }
        quiz = data;
        current = 0;
        score = 0;
        document.getElementById("userInfoForm").style.display = "none";
        document.getElementById("quizBox").style.display = "block";
        showQuestion();
      })
      .catch(err => {
        alert("Failed to load questions.");
        console.error(err);
      });
  });
   function showQuestion() {
    if (current >= quiz.length) {
      document.querySelector(".quiz").innerHTML = `
        <h2>Congratulations! Quiz Completed!</h2>
        <p>Your Score: ${score}/${quiz.length}</p>
        <div class="end-buttons">
          <button onclick="window.location.reload()">Exit</button>
          <button onclick="printCertificate()">Print Certificate</button>
        </div>`;
      return;
    }
    const q = quiz[current];
    const questionText = `Q${q.id}: ${q.q}`; 
    document.getElementById("question").innerText = questionText;
    const optDiv = document.getElementById("options");
    optDiv.innerHTML = "";
    document.getElementById("feedback").innerText = "";
    answered = false;
    q.options.forEach((text, i) => {
      const label = document.createElement("label");
      const input = document.createElement("input");
      input.type = "radio";
      input.name = "option";
      input.value = i;	
      label.appendChild(input);
      label.appendChild(document.createTextNode(" " + text));
      optDiv.appendChild(label);
    });
    resetTimer();
  }
  function submitAnswer() {
  if (answered) return;
  clearInterval(timer);
  const selected = document.querySelector('input[name="option"]:checked');
  const feedback = document.getElementById("feedback");
  if (!selected) {
    feedback.innerText = "Please select an answer.";
    feedback.style.color = "red";
    return;
  }
  const answer = parseInt(selected.value);
  const correct = quiz[current].correct;
  if (answer === correct) {
    feedback.innerText = "Correct!";
    feedback.style.color = "green";
    score++;
  } else {
    feedback.innerText = "Wrong! Correct: " + quiz[current].options[correct];
    feedback.style.color = "red";
  }
  document.querySelectorAll('input[name="option"]').forEach(input => input.disabled = true);
  answered = true; 
  setTimeout(() => {
    current++;
    showQuestion();
  }, 1000); 
}
function nextQuestion() {
  if (!answered) {
    document.getElementById("feedback").innerText = "You skipped this question.";
    document.getElementById("feedback").style.color = "red";
  }
  clearInterval(timer);
  current++;
  setTimeout(showQuestion, 1000); 
}
  function resetTimer() {
    clearInterval(timer);
    timeLeft = 15;
    updateTimerDisplay();
    timer = setInterval(() => {
      timeLeft--;
      updateTimerDisplay();
      if (timeLeft <= 0) {
        clearInterval(timer);
        document.getElementById("feedback").innerText = "Time's up!";
        document.getElementById("feedback").style.color = "darkred";
        document.querySelectorAll('input[name="option"]').forEach(input => input.disabled = true);
        answered = true;
      }
    }, 1000);
  }
  function updateTimerDisplay() {
    const timerElement = document.getElementById("timer");
    timerElement.innerText = timeLeft;
    if (timeLeft <= 5) {
      timerElement.style.background = "red";
      timerElement.style.color = "white";
    } else {
      timerElement.style.background = "white";
      timerElement.style.color = "black";
    }
  }
 function printCertificate() {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  if (!name || !email) {
    alert("Missing name or email.");
    return;
  }
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "save_score.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    if (xhr.status === 200) {
      if (score === quiz.length) {
        window.open("certificate.php?email=" + encodeURIComponent(email),     "_blank");
      } else {
        alert("Score saved. But you must score 10/10 to get a certificate.");
      }
    } else {
      alert("Error saving score.");
    }
  };
  const data = `name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&score=${score}`;
  xhr.send(data);
}
</script>
</body>
</html>
