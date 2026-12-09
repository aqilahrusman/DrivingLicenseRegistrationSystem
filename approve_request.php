<?php
session_start();
include 'driveconnect.php';

// Include PHPMailer library
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['request_id'])) {
        $request_id = $_POST['request_id'];
        
        // Update the request status to approved
        $sql = "UPDATE request SET status = 'Approved' WHERE request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $request_id);

        if ($stmt->execute()) {
            // Fetch the student's email
            $sql = "SELECT s.stud_email FROM request r JOIN student s ON r.stud_id = s.stud_id WHERE r.request_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $request_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $student_email = $row['stud_email'];
                
                // Send email to the student
                $mail = new PHPMailer(true);
                
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com'; // Set the SMTP server to send through
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'imklsetapak2006@gmail.com'; // SMTP username
                    $mail->Password   = 'bbas yxcs qzlt nkmm'; // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    // Recipients
                    $mail->setFrom('imklsetapak2006@gmail.com', 'Admin IMKL');
                    $mail->addAddress($student_email); // Add a recipient
                    
                    // Content
                    $mail->isHTML(true); // Set email format to HTML
                    $mail->Subject = 'Request Approved';
                    $mail->Body    = 'Dear Student,<br><br>Your request with ID ' . $request_id . ' has been approved. Please contact us at 011-9874567 to confirm your date.<br><br>Best regards,<br>Admin IMKL Setapak';

                    $mail->send();
                    $response = [
                        'success' => true,
                        'message' => 'Request approved successfully and email sent.'
                    ];
                } catch (Exception $e) {
                    $response = [
                        'success' => false,
                        'message' => 'Request approved but email could not be sent. Mailer Error: ' . $mail->ErrorInfo
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Student email not found.'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Failed to approve the request.'
            ];
        }

        // Close the statement
        $stmt->close();
    } else {
        $response = [
            'success' => false,
            'message' => 'Invalid request ID.'
        ];
    }
} else {
    $response = [
        'success' => false,
        'message' => 'Invalid request method.'
    ];
}

// Send the response in JSON format
header('Content-Type: application/json');
echo json_encode($response);
?>
