<?php


class TodoManager
{
    private array $todos = [];

    public function __construct()
    {
        if (!isset($_SESSION['users'][$_SESSION['logged-in-user']]['todos'])) {
            $_SESSION['users'][$_SESSION['logged-in-user']]['todos'] = [];
        }
        $this->todos = $_SESSION['users'][$_SESSION['logged-in-user']]['todos'];
    }

    public function add(string $task)
    {
        $id = uniqid();
        $newTodo = new Todo($id, htmlspecialchars($task));
        $this->todos[$id] = $newTodo;
        $this->save();
    }

    public function delete(string $id)
    {
        if (isset($this->todos[$id])) {
            unset($this->todos[$id]);
            $this->save();
        }
    }

    public function edit(string $id, $task)
    {
        if (isset($this->todos[$id])) {
            $this->todos[$id]->edit(htmlspecialchars($task));
            $this->save();
        }
    }

    public function toggleCompleted(string $id)
    {
        if (isset($this->todos[$id])) {
            $this->todos[$id]->toggleCompleted();
            $this->save();
        }
    }

    public function getTodos(): array
    {
        return $this->todos;
    }

    private function save()
    {
        $_SESSION['users'][$_SESSION['logged-in-user']]['todos'] = $this->todos;
    }
}