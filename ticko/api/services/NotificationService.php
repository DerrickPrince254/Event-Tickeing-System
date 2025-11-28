<?php
require_once __DIR__ . '/../config.php';

class NotificationService {
    private $logDir;

    public function __construct() {
        $this->logDir = __DIR__ . '/../../logs/';
        if (!is_dir($this->logDir)) {
            mkdir($this->logDir, 0777, true);
        }
    }

    public function sendSMS($phone, $message) {
        // Log the attempt first
        $logFile = $this->logDir . 'sms.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[$timestamp] Attempting to send to $phone..." . PHP_EOL, FILE_APPEND);

        // Africa's Talking API URL (Sandbox)
        // Change to https://api.africastalking.com/version1/messaging for Live
        $url = 'https://api.sandbox.africastalking.com/version1/messaging';

        $data = [
            'username' => AT_USERNAME,
            'to'       => $phone,
            'message'  => $message
        ];

        $headers = [
            'apiKey: ' . AT_API_KEY,
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json'
        ];

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Log result
        if ($error) {
            file_put_contents($logFile, "[$timestamp] cURL Error: $error" . PHP_EOL, FILE_APPEND);
            return false;
        }

        file_put_contents($logFile, "[$timestamp] API Response ($httpCode): $response" . PHP_EOL, FILE_APPEND);
        return $httpCode == 201; // 201 Created means success
    }

    public function sendEmailWithPDF($email, $subject, $body, $ticketData) {
        $logFile = $this->logDir . 'email.log';
        $timestamp = date('Y-m-d H:i:s');
        
        // Simulate PDF generation (in a real app, we'd use FPDF or TCPDF)
        $pdfName = 'ticket_' . $ticketData['ticket_code'] . '.pdf';
        $pdfContent = "Simulated PDF Content for Ticket: " . $ticketData['ticket_code'];
        
        $logEntry = "[$timestamp] To: $email | Subject: $subject | Attachment: $pdfName" . PHP_EOL;
        $logEntry .= "Body: $body" . PHP_EOL;
        $logEntry .= "------------------------------------------------" . PHP_EOL;
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        return true;
    }
}
