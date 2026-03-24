<?php
require "db_connect.php";

$sql = "DROP TABLE IF EXISTS students";

try {
    $conn->exec($sql);
    echo "Students table dropped successfully.";
} catch(PDOException $e) {
    echo "Error dropping table: " . $e->getMessage();
}
$conn = null;
?>
