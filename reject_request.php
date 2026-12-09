<?php
session_start();
include 'driveconnect.php';

// Include PHPMailer files
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['request_id']) && isset($_POST['rejection_reason'])) {
        $request_id = $_POST['request_id'];
        $rejection_reason = $_POST['rejection_reason'];

        // Update the request status to rejected
        $sql = "UPDATE request SET status = 'Rejected' WHERE request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $request_id);

        if ($stmt->execute()) {
            // Fetch student email
            $sql = "SELECT s.stud_email FROM request r JOIN student s ON r.stud_id = s.stud_id WHERE r.request_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $request_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $student_email = $row['stud_email'];

                // Send rejection email
                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // Set your SMTP server
                    $mail->SMTPAuth = true;
                    $mail->Username = 'imklsetapak2006@gmail.com'; // SMTP username
                    $mail->Password = 'bbas yxcs qzlt nkmm'; // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('imklsetapak2006@gmail.com', 'Admin IMKL');
                    $mail->addAddress($student_email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Request Rejected';
                    $mail->Body    = 'Dear Student,<br><br>Your request with ID ' . $request_id . ' has been rejected for the following reason : '. htmlspecialchars($rejection_reason). '<br><br>Please contact us at 011-9874567 for confirmation.<br><br>Best regards,<br>Admin IMKL Setapak';

                    $mail->send();
                } catch (Exception $e) {
                    // Handle error
                }
            }

            $response = [
                'success' => true,
                'message' => 'Request rejected successfully.'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Failed to reject the request.'
            ];
        }

        $stmt->close();
    } else {
        $response = [
            'success' => false,
            'message' => 'Invalid request ID or reason.'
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
