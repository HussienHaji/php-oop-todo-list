<?php

include "classes/todo.class.php";
include 'classes/auth.class.php';
include 'classes/todoManager.class.php';


$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header("Location: views/signup.html");
    exit;
}

$todos = [];


$todoManager = new TodoManager();

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    switch ($_POST["action"]) {
        case "add":
            $todoManager->add($_POST["task"]);
            break;
        case 'edit':
            if (!empty($_POST['task']) && isset($_POST['id'])) {
                $todoManager->edit((string)$_POST['id'], $_POST['task']);
            }
            break;
        case 'toggle':
            if (isset($_POST['id'])) {
                $todoManager->toggleCompleted((string)$_POST['id']);
            }
            break;
        case 'delete':
            if (isset($_POST['id'])) {
                $todoManager->delete((string)$_POST['id']);
            }
            break;
        case 'logout':
            $auth->logout();
    }
}

$todos = $todoManager->getTodos();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form class="logout" method="post">
        <button type="submit" name="action" value="logout" class="btn btn-logout">Logout</button>
    </form>
    <!-- Add Todo -->
    <form method="post" class="top">
        <h1>Todo</h1>
        <div class="form-control">
            <input type="text" name="task" placeholder="New task..." required>
            <button type="submit" name="action" value="add">Add</button>
        </div>
    </form>
    <ul>
        <?php foreach ($todos as $todo1): ?>
        <li class="todo">
            <span class="<?= $todo1->completed ? 'completed' : '' ?>">
                <?php echo $todo1->task ?>
            </span>
            <span>
                <!-- Toggle -->
                <form method="post" class="inline">
                    <input type="hidden" name="id" value="<?= $todo1->id ?>">
                    <button type="submit" name="action" value="toggle">
                        <?= $todo1->completed ? 'Undo' : 'Complete' ?>
                    </button>
                </form>
                <!-- Edit -->
                <form method="post" class="inline">
                    <input type="hidden" name="id" value="<?= $todo1->id ?>">
                    <input type="text" name="task" placeholder="Edit task" required>
                    <button type="submit" name="action" value="edit">Edit</button>
                </form>
                <!-- Delete -->
                <form method="post" class="inline">
                    <input type="hidden" name="id" value="<?= $todo1->id ?>">
                    <button type="submit" name="action" value="delete">Delete</button>
                </form>
            </span>
        </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>