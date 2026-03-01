<?php
include('../includes/db_connect.php');

$customer_id = intval($_GET['customer_id'] ?? 0);

// Get active meter
$meter = $conn->query("
    SELECT meter_id 
    FROM smart_meters 
    WHERE customer_id = $customer_id 
    AND status = 'active'
")->fetch_assoc();

if (!$meter) {
    echo json_encode(['reading' => 0]);
    exit;
}

$meter_id = $meter['meter_id'];

// Get all readings for current month
$result = $conn->query("
    SELECT reading_value
    FROM meter_readings
    WHERE meter_id = $meter_id
    AND MONTH(recorded_at) = MONTH(CURDATE())
    AND YEAR(recorded_at) = YEAR(CURDATE())
    ORDER BY recorded_at ASC
");

$readings = [];
while ($row = $result->fetch_assoc()) {
    $readings[] = $row['reading_value'];
}

// Calculate monthly consumption
if (count($readings) >= 2) {
    $units = end($readings) - $readings[0];
} elseif (count($readings) === 1) {
    // $units = $readings[0];
    $units = 0;
} else {
    $units = 0;
}

echo json_encode(['reading' => $units]);
