<?php
/**
 * Email sending helper function using Brevo SMTP
 * 
 * SMTP Configuration:
 * - Server: smtp-relay.brevo.com
 * - Port: 587 (TLS)
 * - Username: Your verified Brevo email address
 * - Password: Your SMTP API key (xsmtpsib-...)
 * 
 * To get your Brevo SMTP API key:
 * 1. Go to https://app.brevo.com
 * 2. Settings > API Keys
 * 3. Create an SMTP API key
 * 4. Add it to config.php as BREVO_API_KEY
 */

require_once __DIR__ . '/config.php';

// Load PHPMailer if available
$phpmailerPath = __DIR__ . '/vendor/autoload.php';
if (file_exists($phpmailerPath)) {
    require_once $phpmailerPath;
}

/**
 * Send password reset email via Brevo SMTP
 * 
 * @param string $toEmail Recipient email address
 * @param string $toName Recipient name
 * @param string $username Username
 * @param string $newPassword New password to send
 * @return array ['success' => bool, 'message' => string]
 */
function sendPasswordResetEmail($toEmail, $toName, $username, $newPassword) {
    // Check if Brevo SMTP key is configured
    if (empty(BREVO_API_KEY)) {
        return [
            'success' => false,
            'message' => 'Email service not configured. Please add BREVO_API_KEY (SMTP key) to config.php'
        ];
    }

    // Check if PHPMailer is installed
    $vendorPath = __DIR__ . '/vendor/autoload.php';
    if (!file_exists($vendorPath)) {
        return [
            'success' => false,
            'message' => 'PHPMailer not installed. Run "composer install" in the project root.'
        ];
    }

    // Check if PHPMailer classes exist
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        return [
            'success' => false,
            'message' => 'PHPMailer classes not found. Please ensure composer dependencies are installed.'
        ];
    }

    // Prepare email content
    $emailSubject = 'Password Reset - TheraCare';
    
    $emailBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #0ea5e9; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { background-color: #f8f9fa; padding: 30px; border-radius: 0 0 5px 5px; }
            .credentials-box { background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #0ea5e9; }
            .credentials-box p { margin: 10px 0; }
            .password { font-family: monospace; font-size: 18px; font-weight: bold; color: #0ea5e9; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            .warning { background-color: #fef3c7; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #f59e0b; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>TheraCare Password Reset</h1>
            </div>
            <div class='content'>
                <p>Hello " . htmlspecialchars($toName) . ",</p>
                
                <p>Your password has been reset by an administrator. Here are your new login credentials:</p>
                
                <div class='credentials-box'>
                    <p><strong>Username:</strong> " . htmlspecialchars($username) . "</p>
                    <p><strong>New Password:</strong> <span class='password'>" . htmlspecialchars($newPassword) . "</span></p>
                </div>
                
                <div class='warning'>
                    <p><strong>⚠️ Important:</strong> Please log in immediately and change your password for security reasons.</p>
                </div>
                
                <p>If you did not request this password reset, please contact the administrator immediately.</p>
                
                <p>Best regards,<br><strong>TheraCare Team</strong></p>
            </div>
            <div class='footer'>
                <p>This is an automated email. Please do not reply to this message.</p>
                <p>&copy; " . date('Y') . " TheraCare. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    try {
        // Use BREVO_SMTP_USERNAME if defined, otherwise fallback to EMAIL_FROM_ADDRESS
        $smtpUsername = defined('BREVO_SMTP_USERNAME') ? BREVO_SMTP_USERNAME : EMAIL_FROM_ADDRESS;
        
        // Try both port 587 (TLS) and port 465 (SSL)
        $ports = [
            ['port' => 587, 'secure' => \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS],
            ['port' => 465, 'secure' => \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS]
        ];
        
        $lastError = '';
        $success = false;
        
        foreach ($ports as $config) {
            try {
                // Create new PHPMailer instance for each attempt
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                // SMTP Configuration for Brevo
                $mail->isSMTP();
                $mail->Host = 'smtp-relay.brevo.com';
                $mail->SMTPAuth = true;
                $mail->Username = $smtpUsername; // Your Brevo SMTP login
                $mail->Password = BREVO_API_KEY; // Your SMTP API key (xsmtpsib-...)
                
                // Configure port and encryption
                $mail->SMTPSecure = $config['secure'];
                $mail->Port = $config['port'];
                
                // Enable debug output to capture detailed SMTP errors
                $mail->SMTPDebug = 2; // 2 = show client messages and server responses
                $mail->Debugoutput = function($str, $level) use (&$lastError) {
                    error_log("PHPMailer SMTP Debug Level $level: $str");
                    $lastError .= $str . "\n";
                };
                $mail->CharSet = 'UTF-8';
                $mail->Timeout = 30;
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];

                // Email content
                $mail->setFrom(EMAIL_FROM_ADDRESS, EMAIL_FROM_NAME);
                $mail->addAddress($toEmail, $toName);
                $mail->isHTML(true);
                $mail->Subject = $emailSubject;
                $mail->Body = $emailBody;

                // Send email
                $mail->send();
                
                // Success! Exit loop
                $success = true;
                break;
                
            } catch (\Exception $e) {
                // Save error for this attempt
                $lastError = "Port {$config['port']} failed: " . $mail->ErrorInfo . " | " . $e->getMessage();
                error_log("SMTP attempt failed on port {$config['port']}: " . $lastError);
                continue; // Try next port
            }
        }
        
        if ($success) {
            return [
                'success' => true,
                'message' => 'Password reset email sent successfully'
            ];
        } else {
            // All attempts failed
            return [
                'success' => false,
                'message' => 'Failed to send email: SMTP Error: Could not authenticate. Debug: ' . substr($lastError, 0, 200)
            ];
        }
        
    } catch (\Exception $e) {
        // Capture detailed error information
        error_log("PHPMailer Exception: " . $e->getMessage());
        
        return [
            'success' => false,
            'message' => 'Failed to send email: Exception: ' . $e->getMessage()
        ];
    }
}

/**
 * Send appointment request email via Brevo SMTP
 * 
 * @param string $toEmail Recipient email address
 * @param string $toName Recipient name
 * @param string $consultantName Consultant name who is requesting
 * @return array ['success' => bool, 'message' => string]
 */
function sendAppointmentRequestEmail($toEmail, $toName, $consultantName, $customMessage = '') {
    // Check if Brevo SMTP key is configured
    if (empty(BREVO_API_KEY)) {
        return [
            'success' => false,
            'message' => 'Email service not configured. Please add BREVO_API_KEY (SMTP key) to config.php'
        ];
    }

    // Check if PHPMailer is installed
    $vendorPath = __DIR__ . '/vendor/autoload.php';
    if (!file_exists($vendorPath)) {
        return [
            'success' => false,
            'message' => 'PHPMailer not installed. Run "composer install" in the project root.'
        ];
    }

    // Check if PHPMailer classes exist
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        return [
            'success' => false,
            'message' => 'PHPMailer classes not found. Please ensure composer dependencies are installed.'
        ];
    }

    // Prepare email content
    $emailSubject = 'Appointment Request - TheraCare';
    
    $emailBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #0ea5e9; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { background-color: #f8f9fa; padding: 30px; border-radius: 0 0 5px 5px; }
            .message-box { background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #0ea5e9; }
            .cta-button { display: inline-block; background-color: #0ea5e9; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; font-weight: bold; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            .encouragement { background-color: #e0f2fe; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #0ea5e9; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>TheraCare Appointment Recommendation</h1>
            </div>
            <div class='content'>
                <p>Hello " . htmlspecialchars($toName) . ",</p>
                
                <div class='encouragement'>
                    <p>We hope you're doing well! This is <strong>" . htmlspecialchars($consultantName) . "</strong> from the Guidance Office.</p>
                    <p>We'd love to connect and check in on how you're doing. Your well-being is important to us, and we're here to support you.</p>
                </div>
                
                <div class='message-box'>
                    <p>When you have a moment, please consider booking a counseling session so we can support you better. We're here to listen and help.</p>
                    " . (!empty($customMessage) ? "<div style='margin-top: 15px; padding-top: 15px; border-top: 1px solid #e5e7eb;'><p style='font-weight: 500; margin-bottom: 8px;'>Additional Message:</p><p style='color: #4b5563; white-space: pre-wrap;'>" . nl2br(htmlspecialchars($customMessage)) . "</p></div>" : "") . "
                </div>
                
                <p style='text-align: center;'>
                    <a href='https://theracareweb.online' class='cta-button'>Visit TheraCare</a>
                </p>
                
                <p>If you have any questions or concerns, please don't hesitate to reach out to us.</p>
                
                <p>Best regards,<br><strong>" . htmlspecialchars($consultantName) . "</strong><br>TheraCare Team</p>
            </div>
            <div class='footer'>
                <p>This is an automated email. Please do not reply to this message.</p>
                <p>&copy; " . date('Y') . " TheraCare. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    try {
        // Use BREVO_SMTP_USERNAME if defined, otherwise fallback to EMAIL_FROM_ADDRESS
        $smtpUsername = defined('BREVO_SMTP_USERNAME') ? BREVO_SMTP_USERNAME : EMAIL_FROM_ADDRESS;
        
        // Try both port 587 (TLS) and port 465 (SSL)
        $ports = [
            ['port' => 587, 'secure' => \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS],
            ['port' => 465, 'secure' => \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS]
        ];
        
        $lastError = '';
        $success = false;
        
        foreach ($ports as $config) {
            try {
                // Create new PHPMailer instance for each attempt
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                // SMTP Configuration for Brevo
                $mail->isSMTP();
                $mail->Host = 'smtp-relay.brevo.com';
                $mail->SMTPAuth = true;
                $mail->Username = $smtpUsername; // Your Brevo SMTP login
                $mail->Password = BREVO_API_KEY; // Your SMTP API key (xsmtpsib-...)
                
                // Configure port and encryption
                $mail->SMTPSecure = $config['secure'];
                $mail->Port = $config['port'];
                
                // Enable debug output to capture detailed SMTP errors
                $mail->SMTPDebug = 2; // 2 = show client messages and server responses
                $mail->Debugoutput = function($str, $level) use (&$lastError) {
                    error_log("PHPMailer SMTP Debug Level $level: $str");
                    $lastError .= $str . "\n";
                };
                $mail->CharSet = 'UTF-8';
                $mail->Timeout = 30;
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];

                // Email content
                $mail->setFrom(EMAIL_FROM_ADDRESS, EMAIL_FROM_NAME);
                $mail->addAddress($toEmail, $toName);
                $mail->isHTML(true);
                $mail->Subject = $emailSubject;
                $mail->Body = $emailBody;

                // Send email
                $mail->send();
                
                // Success! Exit loop
                $success = true;
                break;
                
            } catch (\Exception $e) {
                // Save error for this attempt
                $lastError = "Port {$config['port']} failed: " . $mail->ErrorInfo . " | " . $e->getMessage();
                error_log("SMTP attempt failed on port {$config['port']}: " . $lastError);
                continue; // Try next port
            }
        }
        
        if ($success) {
            return [
                'success' => true,
                'message' => 'Appointment request email sent successfully'
            ];
        } else {
            // All attempts failed
            return [
                'success' => false,
                'message' => 'Failed to send email: SMTP Error: Could not authenticate. Debug: ' . substr($lastError, 0, 200)
            ];
        }
        
    } catch (\Exception $e) {
        // Capture detailed error information
        error_log("PHPMailer Exception: " . $e->getMessage());
        
        return [
            'success' => false,
            'message' => 'Failed to send email: Exception: ' . $e->getMessage()
        ];
    }
}

/**
 * Test email configuration
 * Call this function to verify your Brevo SMTP setup is working
 */
function testEmailConfiguration() {
    if (empty(BREVO_API_KEY)) {
        return [
            'success' => false,
            'message' => 'BREVO_API_KEY (SMTP key) is not set in config.php'
        ];
    }
    
    if (empty(EMAIL_FROM_ADDRESS) || EMAIL_FROM_ADDRESS === 'noreply@theracare.com') {
        return [
            'success' => false,
            'message' => 'Please update EMAIL_FROM_ADDRESS in config.php with your verified Brevo sender email'
        ];
    }

    if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
        return [
            'success' => false,
            'message' => 'PHPMailer not installed. Run "composer install" in the project root.'
        ];
    }
    
    return [
        'success' => true,
        'message' => 'Email configuration looks good'
    ];
}
?>
