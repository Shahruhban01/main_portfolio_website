<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
// Fetch remote DB credentials
$configUrl = 'https://serverwsi.com/api/config.php?export=json';
$configData = json_decode(file_get_contents($configUrl), true);
$configData.map((v) => {
    echo v;
});

if (!$configData) {
    die("❌ Failed to load DB configuration from remote URL");
    }

    // Connect to DB
    $conn = new mysqli(
        $configData['host'],
            $configData['user'],
                $configData['password'],
                    $configData['database']
                    );

                    if ($conn->connect_error) {
                        die("❌ Connection failed: " . $conn->connect_error);
                        }

                        // Now same UI code
                        echo '<!DOCTYPE html>
                        <html lang="en">
                        <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>Database Viewer</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                        <style>
                        body { padding: 20px; background: #f8f9fa; }
                        table { font-size: 14px; }
                        .table-container { margin-bottom: 40px; }
                        </style>
                        </head>
                        <body>
                        <div class="container">
                        <h2 class="mb-4 text-center">📊 Database Tables Viewer</h2>';

                        // Fetch tables
                        $result = $conn->query("SHOW TABLES");
                        if (!$result) die("<div class='alert alert-danger'>Failed: " . $conn->error . "</div>");
                        $tables = [];
                        while ($row = $result->fetch_array()) $tables[] = $row[0];

                        foreach ($tables as $table) {
                            echo "<div class='table-container'>";
                                echo "<h4 class='mt-4'>$table</h4>";

                                    $data = $conn->query("SELECT * FROM `$table` LIMIT 50");
                                        if ($data && $data->num_rows > 0) {
                                                echo "<div class='table-responsive'><table class='table table-bordered table-striped'>";
                                                        echo "<thead><tr>";
                                                                $fields = $data->fetch_fields();
                                                                        foreach ($fields as $f) echo "<th>" . htmlspecialchars($f->name) . "</th>";
                                                                                echo "</tr></thead><tbody>";
                                                                                        while ($r = $data->fetch_assoc()) {
                                                                                                    echo "<tr>";
                                                                                                                foreach ($r as $v) echo "<td>" . htmlspecialchars($v ?? '') . "</td>";
                                                                                                                            echo "</tr>";
                                                                                                                                    }
                                                                                                                                            echo "</tbody></table></div>";
                                                                                                                                                } else {
                                                                                                                                                        echo "<div class='alert alert-info'>No data found in this table.</div>";
                                                                                                                                                            }
                                                                                                                                                                echo "</div>";
                                                                                                                                                                }
                                                                                                                                                                echo '</div></body></html>';
                                                                                                                                                                ?>