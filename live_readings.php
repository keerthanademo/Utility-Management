<?php
include('db_connect.php');

$result = $conn->query("
    SELECT meter_id, reading_value 
    FROM meter_readings 
    WHERE reading_id IN (
        SELECT MAX(reading_id) FROM meter_readings GROUP BY meter_id
    )
");

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>
