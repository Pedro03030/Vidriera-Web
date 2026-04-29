<?php
ini_set('session.cookie_path', '/');
session_start();
header('Content-Type: application/json');
echo json_encode([
    'session_id'  => session_id(),
    'session_data'=> $_SESSION,
    'cookie_path' => ini_get('session.cookie_path'),
    'cookies'     => $_COOKIE,
]);
