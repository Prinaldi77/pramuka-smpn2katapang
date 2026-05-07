<?php
require_once 'includes/config.php';
$cols = $conn->query("DESCRIBE absensi");
while($row = $cols->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
?>
