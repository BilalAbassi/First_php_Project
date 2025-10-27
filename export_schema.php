<?php
/**
 * Pure PHP MySQL schema exporter — no mysqldump needed.
 * Works in browser and saves schema.sql file.
 */
$database = "employee";
$user = "root";
$pass = "";
$host = "localhost";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

    $schema = "-- Database: `$database`\n\n";

    foreach ($tables as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
        $schema .= $create["Create Table"] . ";\n\n";
    }

    $outputFile = __DIR__ . "/schema.sql";
    file_put_contents($outputFile, $schema);

    echo "<h3 style='color:green;'>✅ Schema exported successfully!</h3>";
    echo "<p>File saved as: <b>{$outputFile}</b></p>";

} catch (Exception $e) {
    echo "<h3 style='color:red;'>❌ Error exporting schema!</h3>";
    echo "<p>{$e->getMessage()}</p>";
}
?>
