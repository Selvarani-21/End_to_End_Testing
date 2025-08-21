<?php
include 'includes/db.php';

if (isset($_GET['group_id']) && is_numeric($_GET['group_id'])) {
    $group_id = intval($_GET['group_id']);

    $stmt = $conn->prepare("SELECT id, full_name FROM clients WHERE group_id = ?");
    $stmt->bind_param("i", $group_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $clients = [];
    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }

    echo json_encode(['success' => true, 'clients' => $clients]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid group ID']);
}
