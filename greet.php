<?php
header('Content-Type: application/json');

$name = isset($_GET['name']) ? $_GET['name'] : "Guest";

echo json_encode([
    "message" => "Hello, " . $name . "! Welcome to Mini API."
]);
?>