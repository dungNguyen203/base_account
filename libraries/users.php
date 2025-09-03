<?php

function is_login()
{
    if (isset($_SESSION['is_login']))
        return true;
    return false;
}

function user_login()
{
    if (!empty($_SESSION['user_login'])) {
        return $_SESSION['user_login'];
    }
    return false;
}

function info_user($field = 'id')
{
    global $list_users;
    if (isset($_SESSION['is_login'])) {
        return db_fetch_row("SELECT * FROM `users` WHERE `email` = '{$_SESSION['user_login']}'")[$field];
    }
    return false;
}

