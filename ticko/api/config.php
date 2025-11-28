<?php
// Configuration for external services

// Africa's Talking Credentials
// Get these from your dashboard: https://account.africastalking.com/
define('AT_USERNAME', 'sandbox'); // Use 'sandbox' for testing
define('AT_API_KEY', 'atsk_e68031400e24133681e1e2b629554b130a5d8e05de353eddd78fbb49e88a7f77c0fcc2b6'); // Replace with your actual API Key

// Email Settings (PHPMailer / SMTP) - Optional for now
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your_email@gmail.com');
define('SMTP_PASS', 'your_app_password');

// M-Pesa Daraja API Configuration (Sandbox)
define('MPESA_ENV', 'sandbox'); // sandbox or production
define('MPESA_CONSUMER_KEY', 'rO69F9F7DbNGal9ZM6C4JJbpr1UGc9JNYk4mYxJBMyJyfRGR'); // Replace with your Consumer Key
define('MPESA_CONSUMER_SECRET', 'DkS66cZSCWESO4HIIt8Y80yHW0VAvySJRluAAUfa49uSGMK8B5IzdtTqF7cLSOHR'); // Replace with your Consumer Secret
define('MPESA_SHORTCODE', '174379'); // Lipa na M-Pesa Online Shortcode (Sandbox default)
define('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'); // Sandbox Passkey
define('MPESA_CALLBACK_URL', 'https://your-ngrok-url.ngrok-free.app/ticko/api/mpesa_callback.php'); // Needs to be a live public URL
