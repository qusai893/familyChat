<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageRead implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $readerId;

    public function __construct(Message $message)
    {
        $this->message = $message;
        $this->readerId = auth()->id(); // Okuyan kişinin ID'si
    }

    public function broadcastOn()
    {
        // Mesajı gönderen kişiye bildirim gitmeli
        return new PrivateChannel('familyChat.' . $this->message->sender_id);
    }

    public function broadcastAs()
    {
        return 'MessageRead';
    }

    public function broadcastWith()
    {
        return [
            'message_id' => $this->message->id,
            'reader_id' => $this->readerId,
            'read_at' => now()->toDateTimeString(),
            'conversation_id' => $this->message->conversation_id
        ];
    }
}
