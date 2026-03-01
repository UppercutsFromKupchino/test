<?php

function validateText($data)
{
    if (empty($data['text'])) {
        response(['error' => 'Text required'], 422);
    }
}

function validateId($id)
{
    if (!$id) {
        response(['error' => 'ID required'], 422);
    }
}