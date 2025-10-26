<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($uri, '/'));

$configModules = [
    ['min' => 0,      'max' => 200000,  'file' => 'Manager.php'],
    ['min' => 200001, 'max' => 400000,  'file' => 'Access.php'],
];

if (count($parts) === 2) {
    $randomNum = $parts[0];
    $uuid = $parts[1];

        }
        exit;
    

    http_response_code(404);
    echo 'Module not found';
    exit;


?>
