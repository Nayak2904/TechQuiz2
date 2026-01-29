<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NEXUS | Tech Assessment</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- Timer Display (Initially Hidden) -->
  <div class="timer-box" id="timer">02:00</div>

  <!-- SECTION 1: LOGIN / IDENTITY SCREEN -->
  <div class="container" id="login-screen">
    <h1>Identity Verification</h1>
    <p style="text-align:center; color:#aaa; margin-bottom:30px;">
      Initialize connection protocol. Enter credentials to unlock assessment module.
    </p>

    <div class="login-group">
      <label>ENTER FULL NAME</label>
      <input type="text" id="input-name" placeholder="> ex: Shivajee Nayak">
    </div>

    <div class="login-group">
      <label>ENTER ROLL NUMBER</label>
      <input type="text" id="input-roll" placeholder="> ex: CS-2024-001">
    </div>

    <button class="btn-start" onclick="startQuiz()">INITIALIZE MISSION</button>
  </div>


  <!-- SECTION 2: QUIZ SCREEN (Initially Hidden) -->
  <div class="container hidden" id="quiz-screen">
    <h1 style="font-size: 1.5rem; border-bottom: none; margin-bottom: 10px;">Tactical Assessment</h1>
    <p style="text-align: center; margin-bottom: 30px; color: var(--neon-blue);">
      Candidate: <span id="display-name" style="color:white; font-weight:bold;"></span> |
      Roll: <span id="display-roll" style="color:white; font-weight:bold;"></span>
    </p>

    <form id="quizForm" action="evaluate.php" method="POST">

      <!-- Hidden inputs to pass data to PHP -->
      <input type="hidden" name="username" id="hidden-name">
      <input type="hidden" name="rollnumber" id="hidden-roll">

      <!-- Q1: AI -->
      <div class="question-card">
        <div class="question-text">1. [AI] Which search algorithm is guaranteed to find the shortest path if the
          heuristic is admissible?</div>
        <div class="options">
          <label><input type="radio" name="q1" value="A"> A) Depth-First Search (DFS)</label>
          <label><input type="radio" name="q1" value="B"> B) Breadth-First Search (BFS)</label>
          <label><input type="radio" name="q1" value="C"> C) A* Search</label>
          <label><input type="radio" name="q1" value="D"> D) Hill Climbing</label>
        </div>
      </div>

      <!-- Q2: DAA -->
      <div class="question-card">
        <div class="question-text">2. [DAA] What is the worst-case time complexity of the QuickSort algorithm?</div>
        <div class="options">
          <label><input type="radio" name="q2" value="A"> A) O(n log n)</label>
          <label><input type="radio" name="q2" value="B"> B) O(n²)</label>
          <label><input type="radio" name="q2" value="C"> C) O(n)</label>
          <label><input type="radio" name="q2" value="D"> D) O(log n)</label>
        </div>
      </div>

      <!-- Q3: Security -->
      <div class="question-card">
        <div class="question-text">3. [Security] Which attack involves an attacker intercepting communication between
          two parties?</div>
        <div class="options">
          <label><input type="radio" name="q3" value="A"> A) Denial of Service (DoS)</label>
          <label><input type="radio" name="q3" value="B"> B) Phishing</label>
          <label><input type="radio" name="q3" value="C"> C) Man-in-the-Middle (MitM)</label>
          <label><input type="radio" name="q3" value="D"> D) SQL Injection</label>
        </div>
      </div>

      <!-- Q4: AI -->
      <div class="question-card">
        <div class="question-text">4. [AI] Who is widely considered the "Father of Artificial Intelligence"?</div>
        <div class="options">
          <label><input type="radio" name="q4" value="A"> A) Alan Turing</label>
          <label><input type="radio" name="q4" value="B"> B) Charles Babbage</label>
          <label><input type="radio" name="q4" value="C"> C) John McCarthy</label>
          <label><input type="radio" name="q4" value="D"> D) Elon Musk</label>
        </div>
      </div>

      <!-- Q5: DAA -->
      <div class="question-card">
        <div class="question-text">5. [DAA] Which data structure is primarily used in Breadth-First Search (BFS)?</div>
        <div class="options">
          <label><input type="radio" name="q5" value="A"> A) Stack</label>
          <label><input type="radio" name="q5" value="B"> B) Queue</label>
          <label><input type="radio" name="q5" value="C"> C) Tree</label>
          <label><input type="radio" name="q5" value="D"> D) Graph</label>
        </div>
      </div>

      <!-- Q6: Security -->
      <div class="question-card">
        <div class="question-text">6. [Security] What does SSL stand for in web security?</div>
        <div class="options">
          <label><input type="radio" name="q6" value="A"> A) Secure Socket Layer</label>
          <label><input type="radio" name="q6" value="B"> B) System Socket Layer</label>
          <label><input type="radio" name="q6" value="C"> C) Super Secure Link</label>
          <label><input type="radio" name="q6" value="D"> D) Secure System Link</label>
        </div>
      </div>

      <!-- Q7: AI -->
      <div class="question-card">
        <div class="question-text">7. [AI] Which component is NOT part of a standard Expert System?</div>
        <div class="options">
          <label><input type="radio" name="q7" value="A"> A) Knowledge Base</label>
          <label><input type="radio" name="q7" value="B"> B) Inference Engine</label>
          <label><input type="radio" name="q7" value="C"> C) User Interface</label>
          <label><input type="radio" name="q7" value="D"> D) Network Router</label>
        </div>
      </div>

      <!-- Q8: DAA -->
      <div class="question-card">
        <div class="question-text">8. [DAA] Merge Sort is an example of which algorithmic strategy?</div>
        <div class="options">
          <label><input type="radio" name="q8" value="A"> A) Greedy Approach</label>
          <label><input type="radio" name="q8" value="B"> B) Divide and Conquer</label>
          <label><input type="radio" name="q8" value="C"> C) Dynamic Programming</label>
          <label><input type="radio" name="q8" value="D"> D) Backtracking</label>
        </div>
      </div>

      <!-- Q9: Security -->
      <div class="question-card">
        <div class="question-text">9. [Security] Which of the following is a symmetric encryption algorithm?</div>
        <div class="options">
          <label><input type="radio" name="q9" value="A"> A) RSA</label>
          <label><input type="radio" name="q9" value="B"> B) AES</label>
          <label><input type="radio" name="q9" value="C"> C) ECC</label>
          <label><input type="radio" name="q9" value="D"> D) Diffie-Hellman</label>
        </div>
      </div>

      <!-- Q10: AI -->
      <div class="question-card">
        <div class="question-text">10. [AI] In Machine Learning, what does 'Overfitting' mean?</div>
        <div class="options">
          <label><input type="radio" name="q10" value="A"> A) The model has not learned enough</label>
          <label><input type="radio" name="q10" value="B"> B) High performance on training data, poor on new
            data</label>
          <label><input type="radio" name="q10" value="C"> C) The model is too slow</label>
          <label><input type="radio" name="q10" value="D"> D) The dataset is too small</label>
        </div>
      </div>

      <!-- Changed button type to submit clearly inside form -->
      <button type="submit" class="btn-submit">LOCK ANSWERS & SUBMIT</button>
    </form>
  </div>

  <script src="script.js"></script>
</body>

</html>