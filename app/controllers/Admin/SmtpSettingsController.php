<?php

declare(strict_types=1);

final class SmtpSettingsController
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function save(array $post): array
    {
        $fields = [
            'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password',
            'smtp_encryption', 'smtp_from_name', 'smtp_from_email',
        ];

        $stmt = $this->pdo->prepare(
            'INSERT INTO settings (`key`, `value`) VALUES (:key, :value)
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)'
        );

        foreach ($fields as $field) {
            $stmt->execute([
                ':key' => $field,
                ':value' => trim((string) ($post[$field] ?? '')),
            ]);
        }

        return ['status' => 'ok', 'message' => 'SMTP ayarları kaydedildi.'];
    }

    public function sendTestEmail(string $recipient): array
    {
        $recipient = filter_var($recipient, FILTER_VALIDATE_EMAIL) ?: '';
        if ($recipient === '') {
            return ['status' => 'error', 'message' => 'Geçerli bir test e-postası giriniz.'];
        }

        $subject = 'Detera SMTP Test';
        $body = "Bu bir test e-postasıdır.";
        $headers = ['Content-Type: text/plain; charset=UTF-8'];

        $ok = @mail($recipient, $subject, $body, implode("\r\n", $headers));

        return $ok
            ? ['status' => 'ok', 'message' => 'Test e-postası gönderildi.']
            : ['status' => 'error', 'message' => 'Sunucu e-posta gönderimini reddetti.'];
    }
}
