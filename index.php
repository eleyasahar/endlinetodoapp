<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>To-Do List App</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h1>📝 To-Do List</h1>

  <form action="" method="POST">
    <input type="text" name="task_name" placeholder="Enter a new task" required>
    <button type="submit" name="add">Add Task</button>
  </form>

  <ul class="task-list">
    <?php
      // Add new task
      if (isset($_POST['add'])) {
  $task = $_POST['task_name'];

  $sql = "INSERT INTO tasks (task_name) VALUES ('$task')";
  if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }
}


      // Display all tasks
      $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
      while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['task_name']) . "</li>";
      }
    ?>
  </ul>
</div>

</body>
</html>
