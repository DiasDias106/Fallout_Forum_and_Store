<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destino = isset($_POST['destino']) ? $_POST['destino'] : 'No name';
    $emailAddress = isset($_POST['email']) ? $_POST['email'] : 'Sem email';
    $message = isset($_POST['message']) ? $_POST['message'] : 'No message';
    $assunto = isset($_POST['assunto']) ? $_POST['assunto'] : 'No message';

    $email = new PHPMailer(true);

    try {
        $email->isSMTP();
        $email->Host = '127.0.0.1';
        $email->Port = 1025;
        $email->SMTPAuth = false;

        $email->setFrom('someone@example.com', "Eviador");
        $email->addAddress('someone@example.com', "Recebedor");

        $email->isHTML(true);
        $email->Subject = $assunto;
        $email->Body = "
            <h1>New contact message</h1>
            <p><strong>E-mail:</strong> {$emailAddress}</p>
            <p><strong>Destinatario:</strong> {$destino}</p>
            <p><strong>Subject:</strong> {$assunto}</p>
            <p><strong>Message:</strong></p>
            <p>{$message}</p>
        ";

        $email->send();
        echo 'Message sent successfully!';
    } catch (Exception $e) {
        echo 'Error sending message: ' . $e->getMessage();
    }
} else {
    echo 'Invalid method';
}
