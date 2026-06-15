<?php

include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM tabs WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}

header('Location: list.php');
exit;
