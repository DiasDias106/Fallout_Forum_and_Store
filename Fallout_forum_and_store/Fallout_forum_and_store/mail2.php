<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $destino = $_POST['destino'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['message'];

    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email!";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = //enter your email here
        $mail->Password = //enter your app password here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($email, 'Email Encaminhado');
        $mail->addAddress($destino);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = nl2br($mensagem);
        $mail->AltBody = strip_tags($mensagem);

        $mail->send();
        echo 'Email sent successfully to ' . $email . '!';
        header('Location: sucesso2.php?email=' . urlencode($email));
    } catch (Exception $e) {
        echo "Error sending the email: {$mail->ErrorInfo}";
        header('Location: erro2.php');
    }
} else {
    echo "Error: Form not submitted correctly.";
    header('Location: erro2.php');
}
?>

