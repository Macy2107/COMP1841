<?php

use App\Services\Mailer;

class MailService {
    private array $cfg;
    private string $lastError = '';

    public function __construct() {
        $config = require __DIR__ . '/../../config/config.php';
        $this->cfg = $config['mail'];
    }

    public function getLastError(): string {
        return $this->lastError;
    }
    /**
     * Send the adoption request to the pet post's email address.
     * $pet = row from Pet::findWithOwner() (includes species_type, created_by)
     */
    public function sendAdoption($pet): string {
        $fields = [
            'Name'    => $pet['name'],
            'Type'    => $pet['species_type'],
            'Age'     => $pet['age'],
            'Gender'  => $pet['gender'],
            'Status'  => $pet['status'],
            'Email'   => $pet['email'],
            'Address' => $pet['address'],
            'Story'   => $pet['story'],
        ];

        $body = '<h2 style="color:#2e694d;font-family:Arial,sans-serif;">Someone wants to adopt '
            . htmlspecialchars($pet['name']) . '</h2>';

        foreach ($fields as $label => $value) {
            $body .= '<p style="font-family:Arial,sans-serif;margin:4px 0;">'
                . '<b style="color:#83AF98;">' . htmlspecialchars($label) . ':</b> '
                . '<span style="color:#000000;">' . htmlspecialchars((string) $value) . '</span></p>';
        }
        $body .= '<i style="font-family:Arial,sans-serif;color:#752525;font-weight:bold;margin-top:16px;">'
            . 'Confirmation successful: The pet adopter will reach you out asap 😊!! <br>
               Thank you for using our adoption service, your contribution means a lot for us !!!</i>';

        $subject = 'Adoption request for ' . $pet['name'];
        return (new Mailer())->send($pet['email'], $subject, $body);
    }
}
