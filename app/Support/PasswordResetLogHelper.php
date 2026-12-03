<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PasswordResetLogHelper
{
    public const EXPIRY_MINUTES = 5;

    /**
     * Log a compact 1-line password reset link after pruning expired/duplicate entries.
     */
    public static function logResetLink(string $email, string $url): void
    {
        self::cleanup($email);

        $logPath = storage_path('logs/laravel.log');
        $now = now();
        $expiresAt = $now->copy()->addMinutes(self::EXPIRY_MINUTES);

        $line = sprintf(
            "[%s] local.INFO: RESET_PASSWORD_LINK | email=%s | expires_at=%s | url=%s\n",
            $now->format('Y-m-d H:i:s'),
            $email,
            $expiresAt->format('Y-m-d H:i:s'),
            $url
        );

        file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
    }

    /**
     * Remove used reset links (for $usedEmail) and any reset links older than 5 minutes.
     */
    public static function cleanup(?string $usedEmail = null): void
    {
        try {
            DB::table('password_reset_tokens')
                ->where('created_at', '<', now()->subMinutes(self::EXPIRY_MINUTES))
                ->delete();
        } catch (\Throwable) {
            // Ignore DB cleanup errors if table isn't ready
        }

        $logPath = storage_path('logs/laravel.log');
        if (!file_exists($logPath)) {
            return;
        }

        $content = file_get_contents($logPath);
        if ($content === false || $content === '') {
            return;
        }

        $lines = preg_split("/\r\n|\n|\r/", $content);
        $now = now();
        $keptLines = [];
        $changed = false;

        foreach ($lines as $line) {
            if (!str_contains($line, 'RESET_PASSWORD_LINK |')) {
                $keptLines[] = $line;
                continue;
            }

            // Remove if matching the just-used or re-requested email
            if ($usedEmail !== null && str_contains($line, 'email=' . $usedEmail . ' |')) {
                $changed = true;
                continue;
            }

            // Remove if expired (> 5 minutes)
            if (preg_match('/expires_at=(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})/', $line, $matches)) {
                try {
                    $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $matches[1]);
                    if ($now->greaterThanOrEqualTo($expiresAt)) {
                        $changed = true;
                        continue;
                    }
                } catch (\Throwable) {
                    $changed = true;
                    continue;
                }
            }

            $keptLines[] = $line;
        }

        if ($changed) {
            file_put_contents($logPath, implode(PHP_EOL, $keptLines), LOCK_EX);
        }
    }
}
