<?php
include('../includes/db_connect.php');

$customer_id = intval($_GET['customer_id']);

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

// 🔹 All readings for current month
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

// 🔹 Calculate units consumed
if (count($readings) >= 2) {
    $units = end($readings) - $readings[0]; // last - first
} elseif (count($readings) === 1) {
    $units = $readings[0]; // only one reading
} else {
    $units = 0; // no readings
}

echo json_encode(['reading' => $units]);
?>
