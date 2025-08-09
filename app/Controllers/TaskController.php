<?php
class TaskController {
    private $taskModel;

    public function __construct($pdo) {
        $this->taskModel = new Task($pdo);
    }

    public function handleRequest($method, $id = null) {
        $input = json_decode(file_get_contents("php://input"), true);

        switch ($method) {
            case 'GET':
                if ($id) {
                    $task = $this->taskModel->get($id);
                    echo json_encode($task ?: ["error" => "Task not found"]);
                } else {
                    $status = $_GET['status'] ?? null;
                    echo json_encode($this->taskModel->getAll($status));
                }
                break;
            case 'POST':
                echo json_encode($this->taskModel->create($input));
                break;
            case 'PUT':
                echo json_encode($this->taskModel->update($id, $input));
                break;
            default:
                http_response_code(405);
                echo json_encode(["error" => "Method not allowed"]);
        }
    }
}
