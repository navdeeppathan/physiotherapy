<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MailFailoverService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

class AdminMailTestController extends Controller
{
    public function index()
    {
        $primary = [
            'host'         => config('mail.mailers.smtp.host'),
            'port'         => config('mail.mailers.smtp.port'),
            'encryption'   => config('mail.mailers.smtp.encryption'),
            'username'     => config('mail.mailers.smtp.username'),
            'has_password' => !empty(config('mail.mailers.smtp.password')),
            'from_address' => config('mail.from.address'),
        ];

        $backup = [
            'host'         => config('mail.mailers.smtp_backup.host'),
            'port'         => config('mail.mailers.smtp_backup.port'),
            'encryption'   => config('mail.mailers.smtp_backup.encryption'),
            'username'     => config('mail.mailers.smtp_backup.username'),
            'has_password' => !empty(config('mail.mailers.smtp_backup.password')),
            'from_address' => config('mail.mailers.smtp_backup.from_address'),
        ];

        return view('admin.mail.test', compact('primary', 'backup'));
    }

    public function sendTest(Request $request)
    {
        $request->validate([
            'to_email' => 'required|email',
            'mode'     => 'required|in:auto,smtp,smtp_backup',
        ]);

        $to = trim($request->to_email);
        $mode = $request->mode;
        $subject = 'PhysioPii SMTP Test Email';
        $body = "Hello,\n\nThis is a live SMTP test email from the PhysioPii Admin Panel.\nMode: {$mode}\nTime: " . now()->toDateTimeString();

        if ($mode === 'auto') {
            $res = MailFailoverService::sendRaw($to, $subject, $body);
            if ($res['sent']) {
                return response()->json([
                    'success' => true,
                    'message' => "Test email sent successfully to {$to} using [{$res['mailer']}]!",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Both Primary and Backup SMTP failed: ' . $res['error'],
            ], 422);
        }

        try {
            if ($mode === 'smtp_backup' && empty(config('mail.mailers.smtp_backup.host'))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup SMTP host is not configured.',
                ], 422);
            }

            Mail::mailer($mode)->raw($body, function ($message) use ($to, $subject, $mode) {
                $fromAddress = $mode === 'smtp_backup'
                    ? (config('mail.mailers.smtp_backup.from_address') ?: config('mail.from.address'))
                    : config('mail.from.address');
                if ($fromAddress) {
                    $message->from($fromAddress, config('mail.from.name'));
                }
                $message->to($to)->subject($subject);
            });

            return response()->json([
                'success' => true,
                'message' => "Test email sent successfully to {$to} using [{$mode}]!",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => "[{$mode}] Error: " . $e->getMessage(),
            ], 422);
        }
    }

    public function saveConfig(Request $request)
    {
        $envPath = base_path('.env');
        if (!file_exists($envPath) || !is_writable($envPath)) {
            return back()->with('error', '.env file is not writable on this server.');
        }

        $updates = [
            'MAIL_HOST'                => trim((string) $request->input('mail_host')),
            'MAIL_PORT'                => trim((string) $request->input('mail_port', '587')),
            'MAIL_ENCRYPTION'          => trim((string) $request->input('mail_encryption', 'tls')),
            'MAIL_USERNAME'            => trim((string) $request->input('mail_username')),
            'MAIL_FROM_ADDRESS'        => trim((string) $request->input('mail_from_address')),
            'MAIL_BACKUP_HOST'         => trim((string) $request->input('backup_host')),
            'MAIL_BACKUP_PORT'         => trim((string) $request->input('backup_port', '587')),
            'MAIL_BACKUP_ENCRYPTION'   => trim((string) $request->input('backup_encryption', 'tls')),
            'MAIL_BACKUP_USERNAME'     => trim((string) $request->input('backup_username')),
            'MAIL_BACKUP_FROM_ADDRESS' => trim((string) $request->input('backup_from_address')),
        ];

        if ($request->filled('mail_password')) {
            $updates['MAIL_PASSWORD'] = str_replace(' ', '', trim($request->input('mail_password')));
        }
        if ($request->filled('backup_password')) {
            $updates['MAIL_BACKUP_PASSWORD'] = str_replace(' ', '', trim($request->input('backup_password')));
        }

        $envContent = file_get_contents($envPath);
        foreach ($updates as $key => $val) {
            $escaped = '"' . str_replace('"', '\"', $val) . '"';
            if (preg_match("/^{$key}=.*/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$escaped}", $envContent);
            } else {
                $envContent .= "\n{$key}={$escaped}";
            }
        }

        file_put_contents($envPath, $envContent);

        try {
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
            // ignore
        }

        return back()->with('success', 'SMTP settings updated in .env! Click "Send Test Email" now to verify.');
    }
}
