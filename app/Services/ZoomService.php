<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use RuntimeException;

class ZoomService
{
    protected string $baseUrl;
    protected string $accountId;
    protected string $clientId;
    protected string $clientSecret;
    protected string $userId;
    protected string $timezone;

    public function __construct()
    {
        $this->baseUrl = config('services.zoom.base_url', 'https://api.zoom.us/v2');
        $this->accountId = (string) config('services.zoom.account_id');
        $this->clientId = (string) config('services.zoom.client_id');
        $this->clientSecret = (string) config('services.zoom.client_secret');
        $this->userId = (string) config('services.zoom.user_id', 'me');
        $this->timezone = (string) config('services.zoom.timezone', config('app.timezone'));

        if (!$this->accountId || !$this->clientId || !$this->clientSecret) {
            throw new RuntimeException('Zoom credentials are not configured.');
        }
    }
public function getAccessToken(): string
{
    return Cache::remember('zoom_s2s_token', 55 * 60, function () {
        $basic = base64_encode($this->clientId . ':' . $this->clientSecret);

        $url = 'https://zoom.us/oauth/token'
            . '?grant_type=account_credentials'
            . '&account_id=' . $this->accountId;

        $resp = Http::withHeaders([
            'Authorization' => 'Basic ' . $basic,
        ])->post($url);

        if (!$resp->ok()) {
            throw new RuntimeException('Failed to obtain Zoom access token: ' . $resp->body());
        }

        $data = $resp->json();
        return $data['access_token'] ?? '';
    });
}



    public function createMeeting(string $topic, Carbon $startTime, ?int $durationMinutes = null, array $settings = []): array
    {
        $token = $this->getAccessToken();
        $payload = [
            'topic' => $topic,
            'type' => 2, // scheduled
            'start_time' => $startTime->copy()->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z'),
            'timezone' => $this->timezone,
            'duration' => $durationMinutes ?? 60,
            'settings' => array_merge([
                'join_before_host' => true,
                'waiting_room' => false,
                'approval_type' => 2,
                'audio' => 'voip',
                'auto_recording' => 'none',
            ], $settings),
        ];

        $resp = Http::withToken($token)
            ->post($this->baseUrl . '/users/' . urlencode($this->userId) . '/meetings', $payload);

        // Zoom يعيد 201 Created عند النجاح، لذا نستخدم successful() بدل ok()
        if (!$resp->successful()) {
            throw new RuntimeException('Failed to create Zoom meeting: ' . $resp->body());
        }
        $data = $resp->json();
        return [
            'id' => (string)($data['id'] ?? ''),
            'join_url' => (string)($data['join_url'] ?? ''),
            'password' => (string)($data['password'] ?? ''),
            'start_time' => (string)($data['start_time'] ?? ''),
        ];
    }

    public function updateMeeting(string $meetingId, array $attributes): void
    {
        $token = $this->getAccessToken();
        $resp = Http::withToken($token)
            ->patch($this->baseUrl . '/meetings/' . urlencode($meetingId), $attributes);
        if (!$resp->noContent() && !$resp->ok()) {
            throw new RuntimeException('Failed to update Zoom meeting: ' . $resp->body());
        }
    }

    public function deleteMeeting(string $meetingId): void
    {
        $token = $this->getAccessToken();
        $resp = Http::withToken($token)
            ->delete($this->baseUrl . '/meetings/' . urlencode($meetingId));
        if (!$resp->noContent() && !$resp->ok()) {
            throw new RuntimeException('Failed to delete Zoom meeting: ' . $resp->body());
        }
    }
}