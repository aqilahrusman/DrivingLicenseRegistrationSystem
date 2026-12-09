<?php
require 'driveconnect.php'; // Include your database connection file

class Request {
    private $data;

    public function __construct() {
        $this->data = $_POST;
    }

    public function input($key) {
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }
}

$request = new Request();

// Validate and sanitize inputs
$stud_id = isset($_POST['stud_id']) ? intval($_POST['stud_id']) : null;
$payment_date = date('Y-m-d H:i:s'); // Current date and time
$payment_total = isset($_POST['payment_total']) ? floatval($_POST['payment_total']) : null;

// Validate required fields
if ($stud_id === null || $payment_total === null) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit();
}

// Insert payment data into database
$sql = "INSERT INTO payment (stud_id, payment_date, payment_total) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isd", $stud_id, $payment_date, $payment_total);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Payment successful!']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
