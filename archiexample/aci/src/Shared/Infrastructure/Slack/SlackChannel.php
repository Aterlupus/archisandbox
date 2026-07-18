<?php

namespace Src\Shared\Infrastructure\Slack;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use LogicException;
use RuntimeException;

class SlackChannel
{
    /**
     * Send the given notification.
     *
     * @param mixed $notifiable
     * @param Notification $notification
     * @return Response|null
     *
     * @throws RequestException
     * @throws ConnectionException
     */
    public function send(mixed $notifiable, Notification $notification): ?Response
    {
        [$channel, $token] = $this->determineRoute($notifiable, $notification);

        $message = $notification->toSlack($notifiable);

        $payload = $this->buildJsonPayload($message, $channel);

        if (!$payload['channel']) {
            throw new LogicException('Slack notification channel is not set.');
        }

        if (!$token) {
            throw new LogicException('Slack API authentication token is not set.');
        }

        $response = Http::asJson()
            ->withToken($token)
            ->post('https://slack.com/api/chat.postMessage', $payload)
            ->throw();

        if ($response->successful() && $response->json('ok') === false) {
            throw new RuntimeException('Slack API call failed with error [' . $response->json('error') . '].');
        }

        return $response;
    }

    /**
     * Build the JSON payload for the Slack chat.postMessage API.
     *
     * @param  array  $message
     * @param  string  $channel
     * @return array
     */
    protected function buildJsonPayload(array $message, string $channel): array
    {
        return array_merge($message, [
            'channel' => $channel ?? $message['channel'] ?? config('services.slack.default_channel'),
        ]);
    }

    /**
     * Determine the API Token and Channel that the notification should be posted to.
     *
     * @param  mixed  $notifiable
     * @param Notification $notification
     * @return array
     */
    protected function determineRoute(mixed $notifiable, Notification $notification): array
    {
        $route = $notifiable->routeNotificationFor('slack', $notification);

        $channel = is_string($route) ? $route : ($route->channel ?? config('services.slack.notify_badass_channel'));
        $token = is_string($route) ? config('services.slack.key') : ($route->token ?? config('services.slack.key'));

        return [$channel, $token];
    }
}
