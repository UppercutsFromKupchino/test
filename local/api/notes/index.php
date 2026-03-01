<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
require_once __DIR__.'/handlers.php';
require_once __DIR__.'/validator.php';

function response($data, $code=200)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Получаем payload
$data = json_decode(file_get_contents('php://input'), true) ?? [];

// Действие: create, update, delete, list
$action = $data['action'] ?? 'list';

switch ($action) {

    case 'list':
        response(getNotes());
        break;

    case 'create':
        response(createNote($data));
        break;

    case 'update':
        $id = $data['id'] ?? null;
        response(updateNote($id, $data));
        break;

    case 'delete':
        $id = $data['id'] ?? null;
        response(deleteNote($id));
        break;

    default:
        response(['error'=>'Unknown action'], 400);
}