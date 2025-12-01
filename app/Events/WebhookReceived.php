<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Webhook Received Event
 * 
 * Fired when a webhook is received from an external service
 */
class WebhookReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $service;
    public $event;
    public $payload;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct($service, $event, $payload)
    {
        $this->service = $service;
        $this->event = $event;
        $this->payload = $payload;
        $this->timestamp = now();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('webhooks'),
            new Channel("webhooks.{$this->service}"),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'service' => $this->service,
            'event' => $this->event,
            'timestamp' => $this->timestamp->toISOString(),
            'payload_size' => strlen(json_encode($this->payload))
        ];
    }
}
