<?php

header('Content-Type: application/json');

include '../config/db.php';

$tabId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($tabId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid tab id.'
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM tabs WHERE id = ?");
$stmt->bind_param("i", $tabId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Tab not found.'
    ]);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    'success' => true,
    'data' => $row
]);