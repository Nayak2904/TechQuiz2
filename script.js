// Variables
const TOTAL_TIME = 2 * 60; // 2 minutes
let timeLeft = TOTAL_TIME;
let timerInterval;

const loginScreen = document.getElementById("login-screen");
const quizScreen = document.getElementById("quiz-screen");
const timerElement = document.getElementById("timer");
const form = document.getElementById("quizForm");

// CHECK: Warn user if running without Server (Fix for "File not found")
window.onload = function () {
  if (window.location.protocol === "file:") {
    alert(
      "CRITICAL WARNING:\n\nYou are running this file directly without a Server.\nPHP will NOT work and you will get 'File Not Found' error.\n\nPlease move this folder to XAMPP 'htdocs' and run via 'localhost'.",
    );
  }
};

// Function called when "Initialize Mission" is clicked
function startQuiz() {
  const nameInput = document.getElementById("input-name").value.trim();
  const rollInput = document.getElementById("input-roll").value.trim();

  // 1. Validation: Check if fields are empty
  if (nameInput === "" || rollInput === "") {
    alert(
      "ACCESS DENIED: Credentials Required.\nPlease enter Name and Roll Number.",
    );
    return;
  }

  // 2. Transfer data to hidden forms and display spans
  document.getElementById("hidden-name").value = nameInput;
  document.getElementById("hidden-roll").value = rollInput;
  document.getElementById("display-name").textContent = nameInput;
  document.getElementById("display-roll").textContent = rollInput;

  // 3. Switch Screens
  loginScreen.classList.add("hidden");
  quizScreen.classList.remove("hidden");
  timerElement.style.display = "block";

  // 4. Start Timer
  timerInterval = setInterval(updateTimer, 1000);
  updateTimer();
}

function updateTimer() {
  const minutes = Math.floor(timeLeft / 60);
  const seconds = timeLeft % 60;

  // Format to 00:00
  timerElement.textContent = `${minutes.toString().padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`;

  // Visual Alert (Red Color)
  if (timeLeft < 30) {
    timerElement.style.borderColor = "#ff003c";
    timerElement.style.color = "#ff003c";
    timerElement.style.boxShadow = "0 0 15px rgba(255, 0, 60, 0.5)";
  }

  if (timeLeft <= 0) {
    clearInterval(timerInterval);
    autoSubmit();
  }
  timeLeft--;
}

function autoSubmit() {
  // Time expired logic
  form.onsubmit = null;
  alert("TIME LIMIT REACHED. System is auto-submitting your responses.");
  form.submit();
}

// Validation on Final Submit
form.onsubmit = function (e) {
  // Check protocol again before submitting
  if (window.location.protocol === "file:") {
    alert("ERROR: Cannot submit to PHP without a Server (Localhost).");
    e.preventDefault();
    return false;
  }

  // Visual feedback on the button
  const btn = document.querySelector(".btn-submit");
  if (btn) {
    btn.innerHTML = "PROCESSING DATA...";
    btn.style.opacity = "0.8";
    btn.style.cursor = "wait";
  }

  // Allow the form to submit naturally to evaluate.php
  return true;
};
