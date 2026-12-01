<?php

namespace useApp\Core\Controller;

use App\Core\Controller;
use App\Models\Pet;
use MailService;

class MailController extends Controller {
    // POST /mail/adopt/{id}
    public function adopt($id = 0) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mail/adopt/' . $id);
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id  = (int)$id;
        $pet = (new Pet())->findWithOwner($id);

        if (!$pet) {
            $_SESSION['alert'] = ['type' => 'danger', 'msg' => 'Pet profile not found.'];
            header('Location: /profiles/show/');
            exit;
        }

        if (empty($pet['email'])) {
            $_SESSION['alert'] = ['type' => 'danger', 'msg' => 'This post has no email address.'];
            header('Location: /profiles/show/' . $id);
            exit;
        }

        $mailer = new MailService();

        if ($mailer->sendAdoption($pet)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'msg'  => 'Adoption request for ' . $pet['name'] . ' was sent to ' . $pet['email'] . '.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'msg'  => 'Could not send the email. ' . $mailer->getLastError()
            ];
        }

        header('Location: /profiles/show/' . $id);
        exit;
    }

}