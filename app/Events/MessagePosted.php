<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast over the standard "pusher" broadcaster (config/broadcasting.php),
 * which Velq's edge speaks. Public "chat" channel: no auth round-trip needed.
 * The server-side broadcaster reaches the edge REST API at PUSHER_HOST/PORT.
 *
 * ShouldBroadcastNow (not the queued ShouldBroadcast): the live update fires
 * synchronously on the request, so the headline WebSocket demo does not depend
 * on a queue worker draining the broadcast job. Async work stays in the queued
 * ProcessMessage job.
 */
class MessagePosted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    public function broadcastOn(): Channel
    {
        return new Channel('chat');
    }

    public function broadcastAs(): string
    {
        return 'MessagePosted';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'author' => $this->message->author,
                'body' => $this->message->body,
                'attachment_url' => $this->message->attachmentUrl(),
                'created_at' => $this->message->created_at?->toIso8601String(),
            ],
        ];
    }
}
