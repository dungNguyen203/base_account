<?php

function add_user($data)
{
    return db_insert('users', $data);
}

function user_exists($username, $email)
{
    $check_user = db_num_rows("SELECT * FROM `users` WHERE `email` = '{$email}' OR `username` = '{$username}'");
//    echo $check_user;
    if ($check_user > 0) {
        return true;
    }
    return false;
}

function delete_user($id)
{
    return db_delete('users', "`id` = {$id}");
}

function get_list_users()
{
    $result = db_fetch_array("SELECT * FROM `users`");
    return $result;
}

function get_user_by_id($id)
{
    $item = db_fetch_row("SELECT * FROM `users` WHERE `id` = {$id}");
    return $item;
}

function active_user($active_token)
{
    return db_update('users', array('is_active' => 1), "`active_token` = '{$active_token}'");
}

function check_active_token($active_token)
{
    $check = db_num_rows("SELECT * FROM `users` WHERE `active_token` = '{$active_token}' AND `is_active` = '0'");
    if ($check > 0) {
        return true;
    }
    return false;
}

function check_login($email, $password)
{
    $email = escape_string($email);
    $user = db_fetch_row("SELECT * FROM `users` WHERE `email` = '{$email}'");

    return !empty($user) && password_verify($password, $user['password_hash']);
}

function check_email($email)
{
    $check_email = db_num_rows("SELECT * FROM `users` WHERE `email` = '{$email}'");
    if ($check_email > 0) {
        return true;
    }
    return false;
}

function update_reset_token($data, $email)
{
    db_update('users', $data, "`email` = '{$email}'");
}

function check_reset_token($reset_token)
{
    $check = db_num_rows("SELECT * FROM `users` WHERE `reset_token` = '{$reset_token}'");
    if ($check > 0) {
        return true;
    }
    return false;
}

function update_pass($data, $reset_token)
{
    db_update('users', $data, "`reset_token` = '{$reset_token}'");
}

function get_user_by_username($username)
{
    $result = db_fetch_row("SELECT * FROM `users` WHERE `username` = '{$username}'");
    if (!empty($result)) {
        return $result;
    }
}

function get_user_by_email($email)
{
    $result = db_fetch_row("SELECT * FROM `users` WHERE `email` = '{$email}'");
    if (!empty($result)) {
        return $result;
    }
}

function update_user_login($username, $data)
{
    db_update('users', $data, "`username` = '{$username}'");
}

function inser_user($data)
{
    db_insert('users', $data);
}