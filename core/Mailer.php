<?php

declare(strict_types=1);

namespace Core;

require_once BASE_PATH . '/libraries/PHPMailer/PHPMailer.php';
require_once BASE_PATH . '/libraries/PHPMailer/SMTP.php';
require_once BASE_PATH . '/libraries/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);

        $this->mailer->isSMTP();
        $this->mailer->Host       = getenv('SMTP_HOST');
        $this->mailer->Port       = getenv('SMTP_PORT');
        $this->mailer->SMTPAuth   = getenv('SMTP_AUTH');
        $this->mailer->Username   = getenv('SMTP_USERNAME');
        $this->mailer->Password   = getenv('SMTP_PASSWORD');
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $this->mailer->setFrom(
            getenv('SMTP_FROM_EMAIL'),
            getenv('SMTP_FROM_NAME')
        );
    }

    public function sendTemplate(string $to, string $subject, string $template, array $data): bool
    {
        try {
            $mailTemplate = new MailTemplate();
            $body = $mailTemplate->render($template, $data);

            $this->mailer->isHTML();
            $this->mailer->clearAllRecipients();
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $body;

            return $this->mailer->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer error: " . $this->mailer->ErrorInfo);
            return false;
        }
    }
}
