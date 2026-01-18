<?php 
$host = "localhost";
$username = "root";
$password = "";
$database_name = "melaundrydb";

$conn = mysqli_connect($host, $username, $password, $database_name);

// Get all table names
$tables = [];
$result = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

$sqlScript = "";

foreach ($tables as $table) { 
    // Table structure
    $result = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
    $row = mysqli_fetch_row($result);
    $sqlScript .= "\n\n" . $row[1] . ";\n\n";

    // Table data
    $result = mysqli_query($conn, "SELECT * FROM `$table`");
    $columnCount = mysqli_num_fields($result);

    while ($row = mysqli_fetch_assoc($result)) {
        $sqlScript .= "INSERT INTO `$table` VALUES(";
        $values = [];

        foreach ($row as $value) {
            if (isset($value)) {
                // Escape special characters and wrap in quotes
                $escaped = mysqli_real_escape_string($conn, $value);
                $values[] = '"' . $escaped . '"';
            } else {
                $values[] = 'NULL';
            }
        }

        $sqlScript .= implode(", ", $values) . ");\n";
    }

    $sqlScript .= "\n"; 
}

if (!empty($sqlScript)) {
    // Save to .sql file
    $backup_file_name = $database_name . '_backup_' . time() . '.sql';
    file_put_contents($backup_file_name, $sqlScript);

    // Download the file
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename=' . basename($backup_file_name));
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($backup_file_name));
    ob_clean();
    flush();
    readfile($backup_file_name);
    unlink($backup_file_name); // delete after download
    exit;
} else {
    echo "No data found or export failed.";
}
?>
