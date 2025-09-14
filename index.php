<?php
session_start();

// Initialize tasks if not set
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Handle add task. Check if task is not empty
if (isset($_POST['add']) && !empty(trim($_POST['task']))) {
  // Add the task to the task list  
  $_SESSION['tasks'][] = ['text' => $_POST['task'], 'done' => false];
}

// Handle toggle task
if (isset($_GET['toggle'])) {
  // Get item ID that is being toggled
  $id = (int) $_GET['toggle'];

  // Toggle the item's boolean flag
  $_SESSION['tasks'][$id]['done'] = !$_SESSION['tasks'][$id]['done'];
  
  // Reload the site
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// Handle delete task
if (isset($_GET['delete'])) {
  // Get ID of the item being deleted
  $id = (int) $_GET['delete'];

  // Delete the item from the list
  unset($_SESSION['tasks'][$id]);

  // Reindex the items in the list
  $_SESSION['tasks'] = array_values($_SESSION['tasks']);
  
  // Reload the site
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pomodoro App</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-6">

  <!-- Timer -->
  <div class="bg-white shadow-lg rounded-2xl p-6 w-full max-w-md text-center">
    <h1 class="text-2xl font-bold mb-4">Pomodoro Timer</h1>
    <div id="timer" class="text-5xl font-mono mb-4">25:00</div>
    <div class="space-x-2">
      <button onclick="startTimer()" class="bg-green-500 text-white px-4 py-2 rounded-xl">Start</button>
      <button onclick="pauseTimer()" class="bg-yellow-500 text-white px-4 py-2 rounded-xl">Pause</button>
      <button onclick="resumeTimer()" class="bg-blue-500 text-white px-4 py-2 rounded-xl">Resume</button>
      <button onclick="resetTimer()" class="bg-red-500 text-white px-4 py-2 rounded-xl">Reset</button>
    </div>
  </div>

  <!-- Task List -->
  <div class="bg-white shadow-lg rounded-2xl p-6 w-full max-w-md mt-6">
    <h2 class="text-xl font-bold mb-4">Task List</h2>

    <form method="post" class="flex mb-4">
      <input type="text" name="task" placeholder="New task..." class="flex-grow border rounded-l-xl px-3 py-2 focus:outline-none">
      <button type="submit" name="add" class="bg-green-500 text-white px-4 py-2 rounded-r-xl">Add</button>
    </form>

    <ul>
      <?php foreach ($_SESSION['tasks'] as $id => $task): ?>
        <li class="flex justify-between items-center mb-2">
          <a href="?toggle=<?= $id ?>" 
             class="<?= $task['done'] ? 'line-through text-gray-500' : '' ?>">
             <?= $task['text'] ?>
          </a>
          <a href="?delete=<?= $id ?>" class="text-red-500">✕</a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>


<!-- JavaScript to handle the timer -->
<script>

  // 25 minutes duration
  let timerDuration = 25 * 60
  let timer = timerDuration
  let interval = null

  // Update the timer display
  function updateDisplay() {
    let minutes = Math.floor(timer / 60)
    let seconds = timer % 60
    document.getElementById("timer").textContent =
      String(minutes).padStart(2,'0') + ":" +  String(seconds).padStart(2,'0')
  }
  // Tick the timer by one second
  function tick() {
    if (timer > 0) {
      timer--;
      updateDisplay()
    } else {
      clearInterval(interval)
      interval = null
      alert("Time's up!")
    }
  }

  // Start the timer
  function startTimer() {
    if (interval) clearInterval(interval)
    interval = setInterval(tick, 1000)
  }

  // Pause the timer
  function pauseTimer() {
    clearInterval(interval)
    interval = null
  }

  // Resume the timer from the stopped state
  function resumeTimer() {
    if (!interval && timer > 0) {
      interval = setInterval(tick, 1000)
    }
  }

  // Reset the timer back to 25 minutes
  function resetTimer() {
    clearInterval(interval)
    interval = null
    timer = timerDuration
    updateDisplay()
  }

  // initialize
  updateDisplay()
</script>

</body>
</html>
