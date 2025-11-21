<?php
require_once __DIR__ . '/config.php';

// PHPMailer
require_once __DIR__ . '/vendor/PHPMailer/src/Exception.php';
require_once __DIR__ . '/vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/PHPMailer/src/SMTP.php';

// FPDF
require_once __DIR__ . '/fpdf/fpdf.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*
|--------------------------------------------------------------------------
| SEND BOOKING EMAIL (Beginner Level)
|--------------------------------------------------------------------------
| This function:
| 1. Creates a PDF receipt
| 2. Emails the PDF to the user
|--------------------------------------------------------------------------
*/

function send_booking_email($email, $name, $event_title, $event_date, $event_venue, $receipt_no)
{
    // ----------------------------------------------------
    // 1. Create PDF Receipt
    // ----------------------------------------------------
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Event Booking Receipt', 0, 1, 'C');

    $pdf->SetFont('Arial', '', 12);
    $pdf->Ln(5);
    $pdf->Cell(0, 8, "Name: $name", 0, 1);
    $pdf->Cell(0, 8, "Event: $event_title", 0, 1);
    $pdf->Cell(0, 8, "Date: $event_date", 0, 1);
    $pdf->Cell(0, 8, "Venue: $event_venue", 0, 1);
    $pdf->Cell(0, 8, "Receipt No: $receipt_no", 0, 1);

    // PDF save location
    $file_path = __DIR__ . "/receipts/receipt_$receipt_no.pdf";

    // Create receipts folder if not exists
    if (!file_exists(__DIR__ . "/receipts")) {
        mkdir(__DIR__ . "/receipts", 0777, true);
    }

    $pdf->Output("F", $file_path);

    // ----------------------------------------------------
    // 2. Send Email with PDF Attachment
    // ----------------------------------------------------
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = MAIL_PORT;

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Your Booking Receipt - $event_title";

        $mail->Body = "
            <h3>Hello $name,</h3>
            <p>Your booking for <strong>$event_title</strong> is confirmed.</p>
            <p>The receipt is attached with this email.</p>
            <hr>
            <p><strong>Receipt No:</strong> $receipt_no</p>
            <p><strong>Event Date:</strong> $event_date</p>
            <p><strong>Venue:</strong> $event_venue</p>
        ";

        // Attach the PDF
        $mail->addAttachment($file_path);

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
?>
