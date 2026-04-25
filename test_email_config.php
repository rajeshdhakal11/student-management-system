<?php
include('./config/email_config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer-master/src/Exception.php';
require 'vendor/PHPMailer-master/src/PHPMailer.php';
require 'vendor/PHPMailer-master/src/SMTP.php';

echo "<h2>📧 Email Configuration Test</h2>";

if(!is_mail_configured()){
    echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px;'>";
    echo "<h3 style='color: #856404; margin-top: 0;'>⚠️ CONFIGURATION NEEDED</h3>";
    echo "<p>Update <strong>config/email_config.php</strong> with valid SMTP credentials first.</p>";
    echo "</div>";
}

$mail = new PHPMailer(true);
try {
    echo "<p><strong>Testing SMTP Connection...</strong></p>";
    
    $mail->isSMTP();
    $mail->Host       = MAIL_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = trim(MAIL_USERNAME);
    $mail->Password   = trim(MAIL_PASSWORD);
    $mail->SMTPSecure = get_mail_encryption() === 'ssl'
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = MAIL_PORT;
    $mail->SMTPDebug  = 0;
    
    // Verify connection
    if($mail->smtpConnect()){
        echo "<div style='background-color: #d4edda; padding: 15px; border-radius: 5px;'>";
        echo "<h3 style='color: #155724; margin-top: 0;'>✅ SUCCESS!</h3>";
        echo "<p><strong>SMTP Connection Verified!</strong></p>";
        echo "<p>Current Configuration:</p>";
        echo "<ul>";
        echo "<li>Host: " . MAIL_HOST . "</li>";
        echo "<li>Port: " . MAIL_PORT . "</li>";
        echo "<li>Username: " . MAIL_USERNAME . "</li>";
        echo "<li>Password: " . str_repeat("*", strlen(MAIL_PASSWORD)) . "</li>";
        echo "</ul>";
        echo "<p><strong>Your email system is ready!</strong> You can now mark students as absent and emails will be sent.</p>";
        echo "</div>";
        $mail->smtpClose();
    } else {
        throw new Exception("Connection failed");
    }
    
} catch (Exception $e) {
    echo "<div style='background-color: #f8d7da; padding: 15px; border-radius: 5px;'>";
    echo "<h3 style='color: #721c24; margin-top: 0;'>❌ ERROR!</h3>";
    echo "<p><strong>" . $e->getMessage() . "</strong></p>";
    echo "<p>This usually means:</p>";
    echo "<ul>";
    echo "<li>❌ SMTP username/email is incorrect in email_config.php</li>";
    echo "<li>❌ SMTP password or app password is incorrect</li>";
    echo "<li>❌ Wrong host/port/encryption for your email provider</li>";
    echo "<li>❌ Provider requires 2FA + app password but it is not set</li>";
    echo "</ul>";
    echo "<p><strong>Fix:</strong></p>";
    echo "<ol>";
    echo "<li>Confirm provider settings in config/email_config.php (host, port, encryption)</li>";
    echo "<li>Generate a fresh app password for Mail from your provider account settings</li>";
    echo "<li>Update config/email_config.php with your sender email and app password</li>";
    echo "<li>Then reload this page to test again</li>";
    echo "</ol>";
    echo "</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Configuration Test</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 30px;
            background-color: #f5f5f5;
        }
        a {
            color: #0066cc;
        }
    </style>
</head>
<body>
</body>
</html>
