<?php
// ── tasks.php ────────────────────────────────────────────────────────────────

class TaskHandler
{
    public function __construct(private PDO $pdo) {}

    /** GET /tasks */
    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    /** POST /tasks */
    public function create(array $body): array
    {
        $title       = trim($body['title'] ?? '');
        $description = trim($body['description'] ?? '');
        $priority    = in_array($body['priority'] ?? '', ['low', 'medium', 'high'])
            ? $body['priority']
            : 'medium';

        if ($title === '') {
            http_response_code(422);
            return ['error' => 'Title is required'];
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO tasks (title, description, priority) VALUES (:title, :description, :priority)'
        );
        $stmt->execute(compact('title', 'description', 'priority'));

        $id = (int) $this->pdo->lastInsertId();
        return $this->findOrFail($id);
    }

    /** PUT /tasks/{id} */
    public function update(int $id, array $body): array
    {
        $task = $this->findOrFail($id);
        if (isset($task['error'])) return $task;

        $completed = isset($body['completed']) ? (int)(bool)$body['completed'] : (int)$task['completed'];
        $title     = isset($body['title'])     ? trim($body['title'])           : $task['title'];
        $priority  = in_array($body['priority'] ?? '', ['low', 'medium', 'high'])
            ? $body['priority']
            : $task['priority'];

        $stmt = $this->pdo->prepare(
            'UPDATE tasks SET title=:title, priority=:priority, completed=:completed WHERE id=:id'
        );
        $stmt->execute(compact('title', 'priority', 'completed', 'id'));

        return $this->findOrFail($id);
    }

    /** DELETE /tasks/{id} */
    public function delete(int $id): array
    {
        $task = $this->findOrFail($id);
        if (isset($task['error'])) return $task;

        $this->pdo->prepare('DELETE FROM tasks WHERE id = :id')->execute(['id' => $id]);
        return ['success' => true, 'id' => $id];
    }

    // ── helpers ───────────────────────────────────────────────────────────────

    private function findOrFail(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            http_response_code(404);
            return ['error' => "Task $id not found"];
        }
        return $row;
    }
}
