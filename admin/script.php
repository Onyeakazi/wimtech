<?php 
// Putting the PHPMailer namespace at the top of the page
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

// Requiring the path to the PHPMailer classes
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

if(isset($_POST['submit'])) {
    $email = htmlentities($_POST['email']);
    $name = htmlentities($_POST['name']);
    $date = htmlentities($_POST['date']);
    // $time = htmlentities($_POST['time']);
    $duration = htmlentities($_POST['duration']);
    $platform = htmlentities($_POST['platform']);

    // Constructing the message
    $message = "
        <h2>Confirmation of Scheduled Consultation</h2>
        <p>Dear [$name],</p>
        <p>We are pleased to inform you that your consultation with our team has been successfully scheduled.</p>
        <h3>Consultation Details:</h3>
        <ul>
            <li><strong>Date/Time</strong> $date</li>
            <li><strong>Duration:</strong> $duration</li>
            <li><strong>Platform:</strong> $platform</li>
        </ul>
        <p>Please ensure that you are available at the scheduled time. If you have any questions or need to reschedule, please let us know as soon as possible.</p>
        <p>We look forward to our meeting and assisting you further.</p>
        <p>Best regards,</p>
        <p>[Mr Wisdom]</p>
        <p>[Manager]</p>
    ";

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'das116.truehost.cloud';
    $mail->SMTPAuth = true;
    $mail->Username = 'info@wisemgs.com'; 
    $mail->Password = 'uUS5O=AhsGD547Ol';   
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender & Recipient
    $mail->setFrom('info@wisemgs.com', 'WiseMigration Global Services');
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->setFrom($email);
    $mail->addAddress($email);
    $mail->Subject = ("$email ('Scheduled Consultation.')");
    $mail->Body = $message;
    $mail->send();

    header("Location: ./mail_sent");
}

?>