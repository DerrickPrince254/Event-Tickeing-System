<?php
header("Content-Type: application/json");

// Log the callback response
$stkCallbackResponse = file_get_contents('php://input');
$logFile = "mpesa_callback.log";
$log = fopen($logFile, "a");
fwrite($log, $stkCallbackResponse . "\n");
fclose($log);

$data = json_decode($stkCallbackResponse, true);

// Process the data (update database, etc.)
// For now, we just log it.

echo json_encode(["result" => "success"]);
?>
