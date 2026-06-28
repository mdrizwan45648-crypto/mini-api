<?php
header('Content-Type: application/json');

$tips = [
    "Practice coding daily",
    "Read documentation",
    "Build small projects",
    "Debug your code",
    "Never stop learning"
];

echo json_encode($tips);
?>