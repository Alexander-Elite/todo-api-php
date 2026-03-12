<?php
// api/index.php
require_once 'Task.php';
header("Content-Type: application/json");

$task = new Task(__DIR__ . '/../db/tasks.sqlite');

$method = $_SERVER['REQUEST_METHOD'];
$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$id = $uri[2] ?? null; // /api/tasks/{id}

function getInput()
{
    $raw = file_get_contents('php://input');
    var_dump($raw);
    // $input = file_get_contents('php://input');
    // var_export ( $input );
    $input  = json_decode(file_get_contents('php://input'), true) ?? [];
    return $input;
}

if ($uri[1] !== 'tasks')
{
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
    exit;
}

switch ($method)
{
    case 'GET':
        if ($id) echo json_encode($task->find($id));
        else echo json_encode($task->all());
        break;

    case 'POST':
        $data = getInput();
        // var_export ( $data );
        if (empty($data['title']))
        {
            http_response_code(422);
            echo json_encode(['error' => 'Title is required']);
            break;
        }
        echo json_encode($task->create($data));
        break;

    case 'PUT':
        if (!$id)
        {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            break;
        }
        $data = getInput();
        echo json_encode($task->update($id, $data));
        break;

    case 'DELETE':
        if (!$id)
        {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            break;
        }

        $task->delete($id);
        http_response_code(204);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
