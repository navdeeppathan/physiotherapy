<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailFailoverService
{
    /**
     * Send plain text email using primary SMTP, automatically failing over to smtp_backup if configured.
     */
    public static function sendRaw(string $to, string $subject, string $body): array
    {
        return self::attemptWithFailover(function (string $mailer) use ($to, $subject, $body) {
            Mail::mailer($mailer)->raw($body, function ($message) use ($to, $subject, $mailer) {
                $fromAddress = $mailer === 'smtp_backup'
                    ? (config('mail.mailers.smtp_backup.from_address') ?: config('mail.from.address'))
                    : config('mail.from.address');
                $fromName = config('mail.from.name');

                if ($fromAddress) {
                    $message->from($fromAddress, $fromName);
                }
                $message->to($to)->subject($subject);
            });
        }, $to);
    }

    /**
     * Send HTML email using primary SMTP, automatically failing over to smtp_backup if configured.
     */
    public static function sendHtml(string $to, string $subject, string $html): array
    {
        return self::attemptWithFailover(function (string $mailer) use ($to, $subject, $html) {
            Mail::mailer($mailer)->send([], [], function ($message) use ($to, $subject, $html, $mailer) {
                $fromAddress = $mailer === 'smtp_backup'
                    ? (config('mail.mailers.smtp_backup.from_address') ?: config('mail.from.address'))
                    : config('mail.from.address');
                $fromName = config('mail.from.name');

                if ($fromAddress) {
                    $message->from($fromAddress, $fromName);
                }
                $message->to($to)->subject($subject)->html($html);
            });
        }, $to);
    }

    private static function attemptWithFailover(callable $sender, string $to): array
    {
        $primary = config('mail.default', 'smtp');
        $errors = [];

        // 1. Try Primary SMTP
        try {
            $sender($primary);
            return ['sent' => true, 'mailer' => $primary, 'error' => null];
        } catch (\Throwable $e) {
            $errors[] = "{$primary}: " . $e->getMessage();
            Log::warning("Primary mail ({$primary}) failed for {$to}: " . $e->getMessage());
        }

        // 2. Try Secondary / Backup SMTP if configured
        $backupHost = config('mail.mailers.smtp_backup.host');
        if (!empty($backupHost)) {
            try {
                $sender('smtp_backup');
                Log::info("Backup mail (smtp_backup) succeeded for {$to} after primary failed.");
                return ['sent' => true, 'mailer' => 'smtp_backup', 'error' => null];
            } catch (\Throwable $e2) {
                $errors[] = "smtp_backup: " . $e2->getMessage();
                Log::warning("Backup mail (smtp_backup) also failed for {$to}: " . $e2->getMessage());
            }
        }

        return [
            'sent'   => false,
            'mailer' => null,
            'error'  => implode(' | ', $errors),
        ];
    }
}
