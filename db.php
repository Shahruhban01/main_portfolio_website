<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Then your DB config loading part
$configUrl = 'https://serverwsi.com/api/config.php?export=json';
$configData = json_decode(file_get_contents($configUrl), true);

if (!$configData) {
    die("❌ Failed to load DB configuration from remote URL");
    }

    $conn = new mysqli(
        "wowsmaindb.cd6yy82yos0i.ap-south-1.rds.amazonaws.com",
            $configData['user'],
                $configData['password'],
                    $configData['database']
                    );

                    if ($conn->connect_error) {
                        die("❌ Connection failed: " . $conn->connect_error);
                        }