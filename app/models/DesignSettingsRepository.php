<?php

declare(strict_types=1);

final class DesignSettingsRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getThemeSettings(): array
    {
        $sql = 'SELECT `key`, `value` FROM settings WHERE `key` IN (?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['theme_primary', 'theme_secondary', 'theme_accent', 'theme_font']);
        $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        return [
            'primary' => $rows['theme_primary'] ?? '#2855d9',
            'secondary' => $rows['theme_secondary'] ?? '#1f2a44',
            'accent' => $rows['theme_accent'] ?? '#17c998',
            'font' => $rows['theme_font'] ?? 'Consolas',
        ];
    }

    public function saveThemeSettings(array $input): void
    {
        $allowed = [
            'theme_primary' => $input['primary'] ?? '#2855d9',
            'theme_secondary' => $input['secondary'] ?? '#1f2a44',
            'theme_accent' => $input['accent'] ?? '#17c998',
            'theme_font' => $input['font'] ?? 'Consolas',
        ];

        $stmt = $this->pdo->prepare(
            'INSERT INTO settings (`key`, `value`) VALUES (:key, :value)
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)'
        );

        foreach ($allowed as $key => $value) {
            $stmt->execute([':key' => $key, ':value' => (string) $value]);
        }
    }
}
