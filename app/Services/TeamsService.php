<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use RuntimeException;

class TeamsService
{
    protected string $tenantId;
    protected string $clientId;
    protected string $clientSecret;
    protected string $organizerId; // UPN/email or user id
    protected string $baseUrl;

    public function __construct()
    {
        $this->tenantId = (string) config('services.teams.tenant_id');
        $this->clientId = (string) config('services.teams.client_id');
        $this->clientSecret = (string) config('services.teams.client_secret');
        $this->organizerId = (string) config('services.teams.organizer_id');
        $this->baseUrl = 'https://graph.microsoft.com/v1.0';

        if (!$this->tenantId || !$this->clientId || !$this->clientSecret || !$this->organizerId) {
            throw new RuntimeException('Microsoft Teams credentials are not configured.');
        }
    }

    public function getAccessToken(): string
    {
        // Cache::forget('ms_graph_token'); // Force refresh for debugging
        // return Cache::remember('ms_graph_token', 55 * 60, function () {
            $url = 'https://login.microsoftonline.com/' . urlencode($this->tenantId) . '/oauth2/v2.0/token';
            
            try {
                $resp = Http::asForm()->post($url, [
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'grant_type' => 'client_credentials',
                    'scope' => 'https://graph.microsoft.com/.default',
                ]);
            } catch (\Exception $e) {
                throw new RuntimeException('Connection failed to Microsoft Identity Platform: ' . $e->getMessage());
            }

            if (!$resp->ok()) {
                \Illuminate\Support\Facades\Log::error('Teams Token Error', ['body' => $resp->body(), 'status' => $resp->status()]);
                throw new RuntimeException('Failed to obtain Microsoft Graph token. Status: ' . $resp->status() . '. Body: ' . $resp->body());
            }

            $data = $resp->json();
            if (empty($data['access_token'])) {
                \Illuminate\Support\Facades\Log::error('Teams Token Missing', ['response' => $data]);
                throw new RuntimeException('Microsoft Graph token response did not contain access_token.');
            }

            return $data['access_token'];
        // });
    }

    /**
     * Create an Online Meeting in Microsoft Teams.
     * Returns [id, join_url].
     */
    public function createMeeting(string $subject, Carbon $startTime, ?int $durationMinutes = null): array
    {
        $token = $this->getAccessToken();
        $duration = $durationMinutes ?? 60;
        $endTime = $startTime->copy()->addMinutes($duration);

        $payload = [
            'startDateTime' => $startTime->copy()->setTimezone('UTC')->toIso8601String(),
            'endDateTime' => $endTime->copy()->setTimezone('UTC')->toIso8601String(),
            'subject' => $subject,
        ];

        $resp = Http::withToken($token)
            ->post($this->baseUrl . '/users/' . urlencode($this->organizerId) . '/onlineMeetings', $payload);

        if (!$resp->ok()) {
            throw new RuntimeException('Failed to create Teams meeting: ' . $resp->body());
        }

        $data = $resp->json();
        return [
            'id' => (string)($data['id'] ?? ''),
            'join_url' => (string)($data['joinUrl'] ?? ''),
        ];
    }

    /**
     * Attempt to delete an online meeting. Some tenants may not allow deletion via Graph.
     */
    public function deleteMeeting(string $meetingId): void
    {
        $token = $this->getAccessToken();
        $resp = Http::withToken($token)
            ->delete($this->baseUrl . '/users/' . urlencode($this->organizerId) . '/onlineMeetings/' . urlencode($meetingId));

        // Graph may return 204 No Content or 404 if already deleted/not found.
        if (!$resp->noContent() && !$resp->ok() && $resp->status() !== 404) {
            throw new RuntimeException('Failed to delete Teams meeting: ' . $resp->body());
        }
    }
}