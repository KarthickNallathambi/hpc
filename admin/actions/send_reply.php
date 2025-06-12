<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/mail_config.php';

// Check login status
checkLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enquiry_id = $_POST['enquiry_id'];
    $recipient_email = $_POST['recipient_email'];
    $recipient_name = $_POST['recipient_name'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Get PHPMailer instance
    $mail = configureMailer();
    
    if ($mail) {
        try {
            // Recipients
            $mail->addAddress($recipient_email, $recipient_name);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            
            // Email body
            $email_body = "<html><body>";
            $email_body .= "<p>Dear " . htmlspecialchars($recipient_name) . ",</p>";
            $email_body .= "<p>" . nl2br(htmlspecialchars($message)) . "</p>";
            $email_body .= "<p>Best regards,<br>Hindusthan College Team</p>";
            $email_body .= "</body></html>";
            
            $mail->Body = $email_body;
            
            // Send email
            $mail->send();
            
            // Log the reply in database
            $stmt = $conn->prepare("INSERT INTO enquiry_replies (enquiry_id, reply_subject, reply_message, sent_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$enquiry_id, $subject, $message]);
            
            // After successful email sending and before redirect
            $stmt = $conn->prepare("UPDATE enquiries SET replied = 1, replied_at = NOW() WHERE id = ?");
            $stmt->execute([$enquiry_id]);
            
            // Redirect with success message
            header('Location: ../dashboard/view_enquiry.php?success=1&message=Reply+sent+successfully');
            exit;
            
        } catch (Exception $e) {
            // Redirect with error message
            header('Location: ../dashboard/view_enquiry.php?error=1&message=Failed+to+send+reply:+' . $e->getMessage());
            exit;
        }
    } else {
        // Redirect with error message
        header('Location: ../dashboard/view_enquiry.php?error=1&message=Mail+configuration+error');
        exit;
    }
}
?>