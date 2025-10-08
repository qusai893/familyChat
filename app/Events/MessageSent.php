<?php

namespace App\Events;

use App\Models\Message;
use App\Models\Contact;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $shouldAddToContacts;

    public function __construct(Message $message, $shouldAddToContacts = false)
    {
        $this->message = $message;
        $this->shouldAddToContacts = $shouldAddToContacts;
    }

    public function broadcastOn()
    {
        // Hem gönderen hem de alıcı için kanallar
        return [
            new PrivateChannel('familyChat.' . $this->message->receiver_id),
            new PrivateChannel('user.' . $this->message->receiver_id) // Yeni kanal ekledik
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }

    public function broadcastWith()
    {
        $contactData = null;

        // Eğer contact eklenmesi gerekiyorsa
        if ($this->shouldAddToContacts) {
            $contact = Contact::where('user_id', $this->message->receiver_id)
                            ->where('contact_id', $this->message->sender_id)
                            ->first();

            if (!$contact) {
                $contact = Contact::create([
                    'user_id' => $this->message->receiver_id,
                    'contact_id' => $this->message->sender_id,
                    'name' => $this->message->sender->name,
                    'status' => 'auto_added'
                ]);
            }

            $contactData = [
                'id' => $contact->id,
                'name' => $contact->name,
                'status' => $contact->status,
                'user' => [
                    'id' => $this->message->sender->id,
                    'name' => $this->message->sender->name,
                    'phone' => $this->message->sender->phone
                ]
            ];
        }

        return [
            'message' => [
                'id' => $this->message->id,
                'sender_id' => $this->message->sender_id,
                'receiver_id' => $this->message->receiver_id,
                'message' => $this->message->message,
                'type' => $this->message->type,
                'is_read' => $this->message->is_read,
                'created_at' => $this->message->created_at->toDateTimeString(),
                'sender' => [
                    'id' => $this->message->sender->id,
                    'name' => $this->message->sender->name,
                ]
            ],
            'contact' => $contactData,
            'should_add_to_contacts' => $this->shouldAddToContacts
        ];
    }
}
