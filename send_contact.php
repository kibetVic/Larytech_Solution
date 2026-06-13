<?php
// send_contact.php - Larytech Solution Contact Form Processor
// Uses PHPMailer with Gmail SMTP

// Load PHPMailer (ensure these paths exist in your wp-includes/PHPMailer/ folder)
require 'wp-includes/PHPMailer/Exception.php';
require 'wp-includes/PHPMailer/PHPMailer.php';
require 'wp-includes/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $first_name = htmlspecialchars($_POST['firstName']);
    $last_name = htmlspecialchars($_POST['lastName']);
    $full_name = $first_name . ' ' . $last_name;
    $email = htmlspecialchars($_POST['email']);
    $phone = isset($_POST['phone']) && !empty($_POST['phone']) ? htmlspecialchars($_POST['phone']) : 'Not provided';
    $subject_type = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    $consent = isset($_POST['consent']) ? 'Yes' : 'No';
    
    // Map subject type to readable format
    $subject_labels = [
        'consulting' => 'Digital Consulting',
        'development' => 'Software Development',
        'partnership' => 'Partnership Opportunity',
        'support' => 'Technical Support',
        'feedback' => 'Feedback',
        'other' => 'Other Inquiry'
    ];
    $inquiry_type = isset($subject_labels[$subject_type]) ? $subject_labels[$subject_type] : ucfirst($subject_type);
    
    // Clean phone number for WhatsApp link
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    if ($clean_phone && substr($clean_phone, 0, 1) == '0') {
        $clean_phone = '254' . substr($clean_phone, 1);
    }
    
    // Create PHPMailer instance
    $mail = new PHPMailer(true);
    
    try {
        // ---------- SMTP Configuration ----------
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        // *** IMPORTANT: Replace with your Larytech Gmail/App Password ***
        $mail->Username   = 'applications.larytech@gmail.com';   // CHANGE THIS
        $mail->Password   = 'your_app_password_here';             // CHANGE THIS (use Gmail App Password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;       // TLS
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('applications.larytech@gmail.com', 'Larytech Solution Contact');
        $mail->addAddress('hello@larytech.com', 'Larytech Team');  // Main recipient
        $mail->addReplyTo($email, $full_name);
        
        // Optional: Add BCC for backup
        // $mail->addBCC('backup@larytech.com');
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Inquiry: {$inquiry_type} - from {$full_name}";
        
        // Email Body - Professional HTML Template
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
                .message-box { background: #ede9fe; padding: 20px; margin: 20px 0; border-left: 5px solid #6d28d9; border-radius: 12px; }
                .contact-box { background: #f1f5f9; padding: 20px; margin: 25px 0; border-radius: 12px; }
                .badge { background: #6d28d9; color: white; padding: 5px 12px; border-radius: 30px; font-size: 12px; display: inline-block; }
                hr { border-color: #e0e7ff; margin: 20px 0; }
                .footer { font-size: 12px; color: #6b7280; text-align: center; padding-top: 20px; }
                a { color: #6d28d9; text-decoration: none; }
                .whatsapp-btn { display: inline-block; background: #25D366; color: white; padding: 8px 16px; border-radius: 30px; text-decoration: none; font-size: 14px; margin-top: 10px; }
                .whatsapp-btn:hover { background: #128C7E; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h2 style='margin:0;'>🚀 Larytech Solution</h2>
                <p style='margin:5px 0 0; opacity:0.9;'>New Contact Form Inquiry</p>
            </div>
            
            <div class='content'>
                <div class='contact-box'>
                    <h3 style='margin-top:0; color: #1e1b4b;'>📞 CONTACT INFORMATION</h3>
                    <p><strong>Name:</strong> {$full_name}</p>
                    <p><strong>Email:</strong> <a href='mailto:{$email}'>{$email}</a></p>
                    <p><strong>Phone:</strong> " . ($phone != 'Not provided' ? "<a href='tel:{$phone}'>{$phone}</a>" : 'Not provided') . "</p>
                    " . ($phone != 'Not provided' && $clean_phone ? "<p><strong>WhatsApp:</strong> <a href='https://wa.me/{$clean_phone}' target='_blank' class='whatsapp-btn'><i class='fab fa-whatsapp'></i> Chat on WhatsApp</a></p>" : "") . "
                </div>
                
                <h3 style='color:#2d1b69;'>📋 INQUIRY DETAILS</h3>
                
                <div class='field'>
                    <span class='label'>Inquiry Type:</span>
                    <span class='value'><span class='badge'>{$inquiry_type}</span></span>
                </div>
                
                <div class='message-box'>
                    <strong style='color:#4c1d95;'>💬 Message / Project Details:</strong>
                    <p style='margin-top: 12px; white-space: pre-wrap;'>{$message}</p>
                </div>
                
                <div class='field'>
                    <span class='label'>Consent Given:</span>
                    <span class='value'>{$consent}</span>
                </div>
                
                <div class='field'>
                    <span class='label'>Submitted On:</span>
                    <span class='value'>" . date('d/m/Y H:i:s') . "</span>
                </div>
                
                <hr>
                <div style='text-align: center;'>
                    <span class='badge'>Contact Form Submission</span>
                </div>
                <p class='footer'>This inquiry was submitted from the Larytech Solution website contact form.</p>
            </div>
        </body>
        </html>
        ";
        
        // Optional: Add alternative plain text version
        $mail->AltBody = "Larytech Solution - New Contact Inquiry\n\n"
            . "Name: {$full_name}\n"
            . "Email: {$email}\n"
            . "Phone: {$phone}\n"
            . "Inquiry Type: {$inquiry_type}\n"
            . "Message: {$message}\n"
            . "Consent: {$consent}\n"
            . "Submitted: " . date('d/m/Y H:i:s');
        
        // Send email
        $mail->send();
        
        // ---------- SUCCESS PAGE ----------
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Message Sent - Larytech Solution</title>
            <meta http-equiv='refresh' content='5;url=conduct.html'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Poppins', 'Segoe UI', sans-serif; background: linear-gradient(135deg, #f5f3ff 0%, #eef2ff 100%); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
                .card { background: white; padding: 40px; border-radius: 32px; box-shadow: 0 25px 45px -12px rgba(0,0,0,0.25); max-width: 550px; width: 100%; text-align: center; }
                .success-icon { color: #10b981; font-size: 70px; margin-bottom: 20px; background: #d1fae5; width: 100px; height: 100px; line-height: 100px; border-radius: 50%; margin-left: auto; margin-right: auto; }
                h2 { color: #1e1b4b; margin-bottom: 12px; font-weight: 700; }
                .subtitle { color: #4b5563; margin-bottom: 25px; }
                .details { background: #f8f7fe; padding: 22px; border-radius: 24px; margin: 25px 0; text-align: left; border: 1px solid #e0d4ff; }
                .details p { margin: 12px 0; color: #374151; }
                .details strong { color: #4c1d95; }
                .redirect { color: #6b7280; font-size: 14px; margin-top: 25px; border-top: 1px solid #e5e7eb; padding-top: 20px; }
                .btn { display: inline-block; background: #6d28d9; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; margin-top: 15px; font-weight: 500; transition: 0.2s; }
                .btn:hover { background: #4c1d95; transform: translateY(-2px); }
                .response-time { background: #ede9fe; padding: 12px; border-radius: 16px; margin-top: 20px; font-size: 14px; color: #4c1d95; }
            </style>
        </head>
        <body>
            <div class='card'>
                <div class='success-icon'>✓</div>
                <h2>Message Sent Successfully!</h2>
                <p class='subtitle'>Thank you for reaching out to Larytech Solution.</p>
                
                <div class='details'>
                    <p><strong>👤 Name:</strong> {$full_name}</p>
                    <p><strong>📧 Email:</strong> {$email}</p>
                    <p><strong>📞 Phone:</strong> " . ($phone != 'Not provided' ? $phone : 'Not provided') . "</p>
                    <p><strong>🏷️ Inquiry Type:</strong> {$inquiry_type}</p>
                </div>
                
                <div class='response-time'>
                    ⏳ Our team will respond to you within <strong>24 hours</strong>
                </div>
                
                <a href='conduct.html' class='btn'>Return to Contact Page</a>
                <p class='redirect'>Redirecting you automatically in 5 seconds...</p>
            </div>
        </body>
        </html>
        ";
        
    } catch (Exception $e) {
        // ---------- ERROR PAGE ----------
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Submission Error - Larytech Solution</title>
            <meta http-equiv='refresh' content='8;url=conduct.html'>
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
                .btn { display: inline-block; background: #6d28d9; color: white; padding: 10px 24px; border-radius: 40px; text-decoration: none; margin-top: 15px; }
            </style>
        </head>
        <body>
            <div class='card'>
                <div class='error-icon'>⚠️</div>
                <h2>Message Delivery Failed</h2>
                <p>We couldn't send your message at this moment. Please try again or contact us directly.</p>
                <div class='error-details'>
                    <strong>Technical Details:</strong> " . htmlspecialchars($mail->ErrorInfo) . "
                </div>
                <div class='contact-box'>
                    <p><strong>📞 Contact us directly:</strong></p>
                    <p>📱 +254 712193413</p>
                    <p>📧 hello@larytech.com</p>
                </div>
                <a href='conduct.html' class='btn'>← Back to Contact Page</a>
                <p class='redirect'>Redirecting in 8 seconds...</p>
            </div>
        </body>
        </html>
        ";
    }
} else {
    // If accessed directly without POST, redirect to contact page
    header("Location: conduct.html");
    exit();
}
?>