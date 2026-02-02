<?php
require 'db.php';
$pdo = getPDO();
$stmt = $pdo->query('SELECT * FROM tasks ORDER BY id DESC');
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <link rel="stylesheet" href="./style.css">
    <style>
    /* Small adjustments so tasks display nicely */
    .tasks-box .task-item{padding:8px;border-bottom:1px solid #eee;display:flex;justify-content:space-between}
    .tasks-box .task-item small{color:#888;font-size:0.8em}
    </style>
</head>
<body>
    <div class="todo">
        <h1>Your To Do</h1>
        <form class="input-box" method="post" action="add_task.php">
            <input type="text" name="task" placeholder="Add New Task" id="task-input">
            <button class=" btn btn-add" type="submit">
                <ion-icon name="add-outline"></ion-icon>
            </button>
        </form>  
        <div class= "tasks-box">
            <?php if (count($tasks) > 0): ?>
                <?php foreach ($tasks as $t): ?>
                   <div class="task-item">
    <div>
        <input type="checkbox">
        <label><?= htmlspecialchars($t['task']) ?></label>
    </div>

    <div>
        <form method="post" action="delete_task.php" style="display:inline">
            <input type="hidden" name="id" value="<?= $t['id'] ?>">
            <button class="btn btn-delete" type="submit">
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </form>
    </div>
</div>

                <?php endforeach; ?>
            <?php else: ?>
                <p>No tasks yet. Add your first task above.</p>
            <?php endif; ?>
        </div>  
        <footer class="footer">
            <p class="remain-tasks">remain task <?php echo count($tasks); ?></p>
            <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet possimus minima quae, deleniti provident delectus? Volupt totam.</p>
        </footer>
    </div>
  
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<!-- <script src="./logic.js"></script> -->
</body>
</html>
