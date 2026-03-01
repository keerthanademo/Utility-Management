<?php
include __DIR__ . '/includes/db_connect.php';

// Example tariff rate (you can fetch from tariff table if needed)
$tariff_rate = 5; 

// Get all active meters
$meters = $conn->query("SELECT meter_id FROM smart_meters WHERE status='active'");

if (!$meters || $meters->num_rows == 0) {
    die("<h3>No active meters found</h3>");
}

echo "<h2>Smart Meter Reading Simulation</h2>";
echo "<hr>";

while ($meter = $meters->fetch_assoc()) {
    $meter_id = $meter['meter_id'];

    // Get last reading
    $lastReading = 0;
    $lastResult = $conn->query("
        SELECT reading_value 
        FROM meter_readings 
        WHERE meter_id = $meter_id 
        ORDER BY recorded_at DESC 
        LIMIT 1
    ");

    if ($lastResult && $lastResult->num_rows > 0) {
        $lastReading = $lastResult->fetch_assoc()['reading_value'];
    }

    // Generate realistic new reading (increase by 50–200 units)
    $newReading = $lastReading + rand(50, 200);

    // Insert new reading into database
    $conn->query("
        INSERT INTO meter_readings (meter_id, reading_value, recorded_at)
        VALUES ($meter_id, $newReading, NOW())
    ");

    // Calculate units consumed
    $unitsConsumed = $newReading - $lastReading;

    // Calculate bill amount
    $billAmount = $unitsConsumed * $tariff_rate;

    // Display result for screenshot
    echo "<div style='margin-bottom:20px; padding:10px; border:1px solid #000;'>";
    echo "<strong>Meter ID:</strong> $meter_id <br>";
    echo "<strong>Previous Reading:</strong> $lastReading <br>";
    echo "<strong>Current Reading:</strong> $newReading <br>";
    echo "<strong>Units Consumed:</strong> $unitsConsumed <br>";
    echo "<strong>Tariff Rate:</strong> ₹$tariff_rate per unit <br>";
    echo "<strong>Total Bill Amount:</strong> ₹$billAmount <br>";
    echo "</div>";
}

echo "<hr>";
echo "<h3>Readings Simulated and Bills Calculated Successfully.</h3>";
?>