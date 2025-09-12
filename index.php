<?php
require 'classes/auth.class.php';

$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header("Location: views/signup.html");
}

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

    <div class="todo-container">
        <button class="btn btn-logout">Logout</button>
        <h2>Todo List</h2>
        <div class="input-section">
            <input type="text" id="todoInput" placeholder="Enter a task">
            <button id="addTodo">Add</button>
        </div>
        <div id="todoList"></div>
    </div>

    <div class="popup" id="editPopup">
        <div class="popup-content">
            <h3>Edit Todo</h3>
            <input type="text" id="editInput">
            <div style="margin-top:10px;">
                <button id="saveEdit">Save</button>
                <button onclick="closePopup()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- <script>
    const todoInput = document.getElementById('todoInput');
    const addTodo = document.getElementById('addTodo');
    const todoList = document.getElementById('todoList');
    const editPopup = document.getElementById('editPopup');
    const editInput = document.getElementById('editInput');
    const saveEdit = document.getElementById('saveEdit');

    let todos = [];
    let currentEditIndex = null;

    function renderTodos() {
        todoList.innerHTML = '';
        todos.forEach((todo, index) => {
            const todoDiv = document.createElement('div');
            todoDiv.className = 'todo-item';

            const leftDiv = document.createElement('div');
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = todo.completed;
            checkbox.onchange = () => toggleComplete(index);
            const span = document.createElement('span');
            span.textContent = todo.text;
            span.className = 'todo-text' + (todo.completed ? ' completed' : '');

            leftDiv.appendChild(checkbox);
            leftDiv.appendChild(span);
            leftDiv.style.display = 'flex';
            leftDiv.style.gap = '10px';
            leftDiv.style.alignItems = 'center';

            const actionsDiv = document.createElement('div');
            actionsDiv.className = 'actions';

            const editBtn = document.createElement('button');
            editBtn.textContent = 'Edit';
            editBtn.className = 'edit';
            editBtn.onclick = () => openPopup(index);

            const deleteBtn = document.createElement('button');
            deleteBtn.textContent = 'Delete';
            deleteBtn.className = 'delete';
            deleteBtn.onclick = () => deleteTodo(index);

            actionsDiv.appendChild(editBtn);
            actionsDiv.appendChild(deleteBtn);

            todoDiv.appendChild(leftDiv);
            todoDiv.appendChild(actionsDiv);

            todoList.appendChild(todoDiv);
        });
    }

    function addNewTodo() {
        const text = todoInput.value.trim();
        if (text) {
            todos.push({
                text,
                completed: false
            });
            todoInput.value = '';
            renderTodos();
        }
    }

    function deleteTodo(index) {
        todos.splice(index, 1);
        renderTodos();
    }

    function toggleComplete(index) {
        todos[index].completed = !todos[index].completed;
        renderTodos();
    }

    function openPopup(index) {
        currentEditIndex = index;
        editInput.value = todos[index].text;
        editPopup.style.display = 'flex';
    }

    function closePopup() {
        editPopup.style.display = 'none';
    }

    function saveEditedTodo() {
        const newText = editInput.value.trim();
        if (newText && currentEditIndex !== null) {
            todos[currentEditIndex].text = newText;
            renderTodos();
            closePopup();
        }
    }

    addTodo.addEventListener('click', addNewTodo);
    saveEdit.addEventListener('click', saveEditedTodo);
    </script> -->
</body>

</html>