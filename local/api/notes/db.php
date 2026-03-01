<?php

use Bitrix\Main\Application;

function notes_db()
{
    return Application::getConnection();
}