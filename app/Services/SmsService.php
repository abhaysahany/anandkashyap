<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends DLT-registered transactional SMS through the cpassweb.in gateway,
 * matching the legacy Anand Kashyap & Associates implementation.
 */
class SmsService
{
    public function sendClientCredentials(string $mobile, string $name, string $password): bool
    {
        // Must match the DLT-approved template text exactly.
        $message = "Dear {$name}.\nYour username - {$name} and Password - {$password}.\nsignin  www.anandkashyapassociates.com\nAnand Kashyap Advocate";

        return $this->send($mobile, $message, config('services.sms.template_id'));
    }

    public function sendCaseDateReminder(
        string $mobile,
        string $courtInitial,
        string $caseNo,
        string $shortTitle,
        string $formattedDate
    ): bool {
        $courtIni = mb_substr(trim($courtInitial), 0, 30);
        $titlePart = mb_substr(trim($shortTitle), 0, 20);
        $msgCode = "{$caseNo}/{$titlePart}";

        $message = "Your case date for {$courtIni} : Filing No {$msgCode} on dated {$formattedDate} has been listed on mentioned date. Advocate Anand Kashyap";

        return $this->send($mobile, $message, config('services.sms.case_date_template_id'));
    }

    public function send(string $mobile, string $message, ?string $templateId = null): bool
    {
        $config = config('services.sms');
        $mobile = preg_replace('/\D/', '', $mobile) ?? '';

        if (! $config['enabled'] || strlen($mobile) !== 10) {
            return false;
        }

        $params = [
            'UserID' => $config['user'],
            'Password' => $config['password'],
            'SenderID' => $config['sender_id'],
            'Phno' => $mobile,
            'Msg' => $message,
            'EntityID' => $config['entity_id'],
            'TemplateID' => $templateId ?: $config['template_id'],
        ];

        // cpassweb.in requires RFC 3986 (%20 for spaces, not +) just like a browser address bar.
        $url = rtrim((string) $config['url'], '?') . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);

        try {
            $response = Http::timeout(15)
                ->withoutVerifying()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get($url);

            Log::info('SMS dispatched', [
                'mobile' => $mobile,
                'template_id' => $params['TemplateID'],
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 300),
            ]);

            if (! $response->successful()) {
                return false;
            }

            $json = $response->json();
            if (is_array($json) && isset($json['Status'])) {
                return strtoupper((string) $json['Status']) === 'OK';
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('SMS failed', [
                'mobile' => $mobile,
                'template_id' => $params['TemplateID'],
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
