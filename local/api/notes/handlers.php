<?php

require_once __DIR__.'/db.php';
require_once __DIR__.'/validator.php';

function getNotes()
{
    $conn = notes_db();

    $res = $conn->query("SELECT id, content FROM notes ORDER BY id DESC");

    return $res->fetchAll();
}

function createNote($data)
{
    validateText($data);

    $conn = notes_db();

    $text = $conn->getSqlHelper()->forSql($data['text']);

    $conn->queryExecute("
        INSERT INTO notes (content) VALUES ('$text')
    ");

    return ['created' => true];
}

function updateNote($id, $data)
{
    validateId($id);
    validateText($data);

    $conn = notes_db();
    $text = $conn->getSqlHelper()->forSql($data['text']);

    $conn->queryExecute("
        UPDATE notes SET content='$text' WHERE id=".(int)$id."
    ");

    return ['updated' => true];
}

function deleteNote($id)
{
    validateId($id);

    $conn = notes_db();

    $conn->queryExecute("
        DELETE FROM notes WHERE id=".(int)$id."
    ");

    return ['deleted' => true];
}