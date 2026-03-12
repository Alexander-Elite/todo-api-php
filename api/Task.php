<?php
// api/Task.php

class Task
{
    private $pdo;

    public function __construct($db_file)
    {
        $this->pdo = new PDO("sqlite:$db_file");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM tasks");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
        $stmt->execute([$data['title'], $data['description'] ?? null, $data['status'] ?? 'pending']);
        return $this->find($this->pdo->lastInsertId());
    }

    public function update($id, $data)
    {
        $task = $this->find($id);
        if (!$task) return null;

        $stmt = $this->pdo->prepare("UPDATE tasks SET title=?, description=?, status=? WHERE id=?");
        $stmt->execute([
            $data['title'] ?? $task['title'],
            $data['description'] ?? $task['description'],
            $data['status'] ?? $task['status'],
            $id
        ]);
        return $this->find($id);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id=?");
        return $stmt->execute([$id]);
    }
}