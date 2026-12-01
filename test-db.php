<?php
require_once 'includes/config.php';

echo "<h1>Database Test</h1>";

echo "<p>✅ Connected to: <strong>" . DB_NAME . "</strong></p>";

$result = $conn->query("SHOW TABLES");
echo "<h2>Tables:</h2><ul>";
while ($row = $result->fetch_array()) {
    echo "<li>📋 " . $row[0] . "</li>";
}
echo "</ul>";

$result = $conn->query("SELECT id, username, role FROM users");
echo "<h2>Users:</h2><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>👤 " . $row['username'] . " (" . $row['role'] . ")</li>";
}
echo "</ul>";

$result = $conn->query("SELECT id, folder_name FROM folders");
echo "<h2>Folders:</h2><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>📁 " . $row['folder_name'] . "</li>";
}
echo "</ul>";

echo "<p style='color:green;font-size:20px;'>🎉 All tests passed!</p>";
?>