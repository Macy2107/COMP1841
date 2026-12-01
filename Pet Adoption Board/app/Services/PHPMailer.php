<?php
namespace App\Services;

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

class Mailer {
    public function send($to, $subject, $html) {
        $c = (require __DIR__ . '/../../config/config.php')['mail'];
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $c['username'];
            $mail->Password   = $c['password'];
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';
            $mail->setFrom($c['username'], 'Pet Adoption Board');
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $mail->send();
            return '';
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
}