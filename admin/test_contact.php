<?php
// Mock POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['name'] = 'Test User';
$_POST['email'] = 'test@example.com';
$_POST['subject'] = 'Test Subject';
$_POST['message'] = 'Test Message ' . date('H:i:s');

// Capture output
ob_start();
require 'contact_api.php';
$output = ob_get_clean();

echo "API Output: " . $output . "\n";

if (file_exists('messages.csv')) {
    echo "SUCCESS: messages.csv exists.\n";
    echo "File Content Preview:\n";
    $content = file_get_contents('messages.csv');
    echo substr($content, 0, 200) . "...\n";
} else {
    echo "FAILURE: messages.csv does not exist.\n";
    // Try to write explicitly to see error
    $fp = fopen('messages.csv', 'a');
    if ($fp === false) {
        echo "Debug: fopen failed. Check permissions.\n";
        echo "Current User: " . get_current_user() . "\n";
    } else {
        echo "Debug: fopen succeeded manually.\n";
        fclose($fp);
    }
}
