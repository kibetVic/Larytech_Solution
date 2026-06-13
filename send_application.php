<?php
// send_application.php - Larytech Solution Partnership Application Processor
// Uses PHPMailer with Gmail SMTP (rebranded from HoneyPlus SACCO)

// Load PHPMailer (ensure these paths exist in your wp-includes/PHPMailer/ folder)
require 'wp-includes/PHPMailer/Exception.php';
require 'wp-includes/PHPMailer/PHPMailer.php';
require 'wp-includes/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $member_name = htmlspecialchars($_POST['member_name']);
    $id_number = htmlspecialchars($_POST['id_number']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = isset($_POST['email']) && !empty($_POST['email']) ? htmlspecialchars($_POST['email']) : 'Not provided';
    $next_of_kin = htmlspecialchars($_POST['next_of_kin']);
    $address = htmlspecialchars($_POST['address']);
    
    // Clean phone number for WhatsApp link
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    if (substr($clean_phone, 0, 1) == '0') {
        $clean_phone = '254' . substr($clean_phone, 1);
    }
    
    // Create PHPMailer instance
    $mail = new PHPMailer(true);
    
    try {
        // ---------- SMTP Configuration (Update these credentials for Larytech) ----------
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        // *** IMPORTANT: Replace with your Larytech Gmail/App Password ***
        $mail->Username   = 'applications.larytech@gmail.com';   // CHANGE THIS
        $mail->Password   = 'your_app_password_here';             // CHANGE THIS (use Gmail App Password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;       // TLS
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('applications.larytech@gmail.com', 'Larytech Solution');
        $mail->addAddress('hello@larytech.com', 'Larytech Team');  // Main recipient
        if ($email != 'Not provided') {
            $mail->addReplyTo($email, $member_name);
        } else {
            $mail->addReplyTo($phone . '@sms.ke', $member_name);
        }
        
        // Optional: Add BCC for backup
        // $mail->addBCC('backup@larytech.com');
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "NEW PARTNERSHIP APPLICATION - " . strtoupper($member_name);
        
        // Email Body - Fully Rebranded for Larytech Solution
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: 'Poppins', Arial, sans-serif; line-height: 1.6; }
                .header { background: linear-gradient(135deg, #1e1b4b, #4c1d95); color: white; padding: 25px; text-align: center; border-radius: 12px 12px 0 0; }
                .content { padding: 25px; background: #f9fafb; }
                .field { margin-bottom: 18px; border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; }
                .label { font-weight: bold; color: #4c1d95; width: 160px; display: inline-block; }
                .value { color: #1f2937; font-size: 16px; }
                .contact-box { background: #ede9fe; padding: 20px; margin: 25px 0; border-left: 5px solid #6d28d9; border-radius: 12px; }
                .contact-box h3 { margin-top: 0; color: #2d1b69; }
                .warning { color: #dc2626; font-size: 12px; }
                .badge { background: #6d28d9; color: white; padding: 5px 12px; border-radius: 30px; font-size: 12px; display: inline-block; }
                hr { border-color: #e0e7ff; margin: 20px 0; }
                a { color: #6d28d9; text-decoration: none; }
                a:hover { text-decoration: underline; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h2 style='margin:0;'>🚀 Larytech Solution</h2>
                <p style='margin:5px 0 0; opacity:0.9;'>New Partnership Application</p>
            </div>
            
            <div class='content'>
                <div class='contact-box'>
                    <h3 style='margin-top:0;'>📞 HOW TO CONTACT APPLICANT:</h3>
                    <p><strong>Call:</strong> <a href='tel:{$phone}'>{$phone}</a></p>
                    <p><strong>WhatsApp:</strong> <a href='https://wa.me/{$clean_phone}' target='_blank'>Click to chat on WhatsApp</a></p>
                    " . ($email != 'Not provided' ? "<p><strong>Email:</strong> <a href='mailto:{$email}'>{$email}</a></p>" : "<p><em>No email provided</em></p>") . "
                </div>
                
                <h3 style='color:#2d1b69;'>📋 PARTNER DETAILS</h3>
                
                <div class='field'>
                    <span class='label'>Full Name:</span>
                    <span class='value'>{$member_name}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>ID / Passport No.:</span>
                    <span class='value'>{$id_number}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Phone Number:</span>
                    <span class='value'>{$phone}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Email Address:</span>
                    <span class='value'>{$email}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Emergency Contact:</span>
                    <span class='value'>{$next_of_kin}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Physical / Business Address:</span>
                    <span class='value'>{$address}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Application Date:</span>
                    <span class='value'>" . date('d/m/Y H:i:s') . "</span>
                </div>
                
                <hr>
                <div style='text-align: center; margin-top: 20px;'>
                    <span class='badge'>Innovation Partner Track</span>
                </div>
                <p style='font-size: 12px; color: #6b7280; text-align: center;'>This application was submitted from the Larytech Solution website.</p>
            </div>
        </body>
        </html>
        ";
        
        // Attach passport photo if uploaded
        if (isset($_FILES['passport']) && $_FILES['passport']['error'] == 0) {
            $mail->addAttachment($_FILES['passport']['tmp_name'], $_FILES['passport']['name']);
        }
        
        // Send email
        $mail->send();
        
        // ---------- SUCCESS PAGE (Rebranded for Larytech) ----------
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Application Received - Larytech Solution</title>
            <meta http-equiv='refresh' content='5;url=index.html#membership'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Poppins', 'Segoe UI', sans-serif; background: linear-gradient(135deg, #f5f3ff 0%, #eef2ff 100%); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
                .card { background: white; padding: 40px; border-radius: 32px; box-shadow: 0 25px 45px -12px rgba(0,0,0,0.25); max-width: 550px; width: 100%; text-align: center; transition: 0.3s; }
                .success-icon { color: #10b981; font-size: 70px; margin-bottom: 20px; background: #d1fae5; width: 100px; height: 100px; line-height: 100px; border-radius: 50%; margin-left: auto; margin-right: auto; }
                h2 { color: #1e1b4b; margin-bottom: 12px; font-weight: 700; }
                .subtitle { color: #4b5563; margin-bottom: 25px; }
                .details { background: #f8f7fe; padding: 22px; border-radius: 24px; margin: 25px 0; text-align: left; border: 1px solid #e0d4ff; }
                .details p { margin: 12px 0; color: #374151; }
                .details strong { color: #4c1d95; }
                .phone-box { background: #ede9fe; padding: 15px; border-radius: 50px; color: #4c1d95; font-weight: bold; margin: 20px 0; display: inline-block; width: auto; }
                .phone-box i { margin-right: 8px; }
                .redirect { color: #6b7280; font-size: 14px; margin-top: 25px; border-top: 1px solid #e5e7eb; padding-top: 20px; }
                .btn { display: inline-block; background: #6d28d9; color: white; padding: 10px 24px; border-radius: 40px; text-decoration: none; margin-top: 15px; font-weight: 500; transition: 0.2s; }
                .btn:hover { background: #4c1d95; transform: translateY(-2px); }
            </style>
        </head>
        <body>
            <div class='card'>
                <div class='success-icon'>✓</div>
                <h2>Application Submitted!</h2>
                <p class='subtitle'>Thank you for your interest in partnering with Larytech Solution.</p>
                
                <div class='details'>
                    <p><strong>👤 Name:</strong> {$member_name}</p>
                    <p><strong>📞 Phone:</strong> {$phone}</p>
                    <p><strong>👥 Emergency Contact:</strong> {$next_of_kin}</p>
                </div>
                
                <div class='phone-box'>
                    <i class='fas fa-phone-alt'></i> We will contact you on <strong>{$phone}</strong> within 24 hours
                </div>
                
                <p style='color: #4c1d95; font-size: 14px;'>✨ A confirmation has also been sent to our partnerships team.</p>
                <a href='index.html' class='btn'>Return to Home</a>
                <p class='redirect'>Redirecting you automatically in 5 seconds...</p>
            </div>
        </body>
        </html>
        ";
        
    } catch (Exception $e) {
        // ---------- ERROR PAGE (Rebranded for Larytech) ----------
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Submission Error - Larytech Solution</title>
            <meta http-equiv='refresh' content='8;url=index.html#membership'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
                .card { background: white; padding: 40px; border-radius: 32px; box-shadow: 0 25px 45px -12px rgba(0,0,0,0.2); max-width: 550px; width: 100%; text-align: center; }
                .error-icon { color: #dc2626; font-size: 70px; margin-bottom: 20px; background: #fee2e2; width: 100px; height: 100px; line-height: 100px; border-radius: 50%; margin-left: auto; margin-right: auto; }
                h2 { color: #991b1b; margin-bottom: 12px; }
                .contact-box { background: #fef3c7; padding: 22px; border-radius: 24px; margin: 25px 0; border-left: 5px solid #f59e0b; text-align: left; }
                .contact-box p { margin: 10px 0; }
                .error-details { background: #f1f5f9; padding: 12px; border-radius: 16px; font-size: 13px; color: #b91c1c; margin: 15px 0; word-break: break-word; }
                .redirect { color: #6b7280; font-size: 14px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='card'>
                <div class='error-icon'>⚠️</div>
                <h2>Submission Error</h2>
                <p>We couldn't process your application at this moment.</p>
                <div class='error-details'>
                    <strong>Technical Details:</strong> " . htmlspecialchars($mail->ErrorInfo) . "
                </div>
                <div class='contact-box'>
                    <p><strong>📞 Please contact us directly:</strong></p>
                    <p>📱 +254 724 443276</p>
                    <p>📧 hello@larytech.com</p>
                    <p>🌐 www.larytech.com</p>
                </div>
                <p class='redirect'>Redirecting you back to the homepage in 8 seconds...</p>
                <a href='index.html' style='display: inline-block; margin-top: 15px; color: #6d28d9;'>← Return now</a>
            </div>
        </body>
        </html>
        ";
    }
} else {
    // If accessed directly without POST, redirect to homepage
    header("Location: index.html#membership");
    exit();
}
?>