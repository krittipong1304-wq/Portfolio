<?php
// Diagnostic script for contact_api.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$logFile = __DIR__ . '/debug_contact.log';
$csvFile = __DIR__ . '/messages.csv';

function logMsg($msg) {
    global $logFile;
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $msg . "\n", FILE_APPEND);
}

logMsg("Diagnostic script started.");

// Check CSV file
if (file_exists($csvFile)) {
    logMsg("CSV file exists.");
    if (is_writable($csvFile)) {
        logMsg("CSV file is writable.");
    } else {
        logMsg("ERROR: CSV file is NOT writable.");
    }
} else {
    logMsg("CSV file does not exist. Trying to create...");
    $fp = fopen($csvFile, 'w');
    if ($fp) {
        logMsg("Successfully created CSV file.");
        fwrite($fp, "\xEF\xBB\xBF"); // BOM
        fputcsv($fp, ['Date', 'Name', 'Email', 'Subject', 'Message']);
        fclose($fp);
    } else {
        logMsg("ERROR: Could not create CSV file. Check directory permissions.");
    }
}

// Check Directory
if (is_writable(__DIR__)) {
    logMsg("Directory " . __DIR__ . " is writable.");
} else {
    logMsg("ERROR: Directory " . __DIR__ . " is NOT writable.");
}

echo "Check debug_contact.log for details.";
