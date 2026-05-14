<?php 
class Todocontroller {
    private Query $query;

    public function __construct(Query $query) {
        $this->query = $query;
    }

    public function addTodo(string $title, string $description, string $priority = 'medium', ?string $due_date = null): bool {
        return $this->query->insert('todos', [
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'due_date' => $due_date,
            'user_id' => $_SESSION['user_id']
        ]);
    }

    public function getTodoById(int $id): array {
        $result = $this->query->select('todos', ['*'], ['id' => $id, 'user_id' => $_SESSION['user_id']]);
        return !empty($result) ? $result[0] : [];
    }

    public function getTodos(): array {
        return $this->query->select('todos', ['*'], ['user_id' => $_SESSION['user_id']]);
    }

    public function updateTodo(int $id, string $title, string $description, string $priority = 'medium', ?string $due_date = null): bool {
        return $this->query->update('todos', [
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'due_date' => $due_date
        ], ['id' => $id, 'user_id' => $_SESSION['user_id']]);
    }

    public function markTodoAsCompleted(int $id): bool {
        return $this->query->update('todos', [
            'is_done' => 1
        ], ['id' => $id, 'user_id' => $_SESSION['user_id']]);
    }

    public function deleteTodo(int $id): bool {
        return $this->query->delete('todos', ['id' => $id, 'user_id' => $_SESSION['user_id']]);
    }

}