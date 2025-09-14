<?php


class Todo
{
    public string $id;
    public string $task;
    public bool $completed;

    public function __construct(string $id, string $task, bool $completed = false)
    {
        $this->id = $id;
        $this->task = $task;
        $this->completed = $completed;
    }

    public function toggleCompleted(): void
    {
        $this->completed = !$this->completed;
    }

    public function edit(string $task): void
    {
        $this->task = $task;
    }
}