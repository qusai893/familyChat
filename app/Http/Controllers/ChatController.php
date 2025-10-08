<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Contact;
use App\Events\MessageSent;
use App\Events\MessageRead;
use App\Events\UserTyping;
use App\Events\UserOnlineStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ChatController extends Controller
{
    public function index($userId = null)
    {
        // Kullanıcının online durumunu güncelle
        Auth::user()->update(['last_seen' => now()]);

        // 1. Normal contacts'ları al
        $normalContacts = Auth::user()->contacts()
            ->where('status', '!=', 'blocked')
            ->with(['contactUser' => function ($query) {
                $query->select('id', 'name', 'phone', 'last_seen');
            }])
            ->get()
            ->pluck('contactUser')
            ->filter();

        // 2. Size mesaj atmış ama contacts'ta olmayan kullanıcıları al
        $messageSenders = Message::where('receiver_id', Auth::id())
            ->whereNotIn('sender_id', Auth::user()->contacts()->pluck('contact_id'))
            ->with(['sender' => function ($query) {
                $query->select('id', 'name', 'phone', 'last_seen');
            }])
            ->get()
            ->pluck('sender')
            ->unique()
            ->filter();

        // 3. İki listeyi birleştir
        $users = $normalContacts->merge($messageSenders)->unique('id');

        $selectedUser = null;
        $messages = [];

        if ($userId) {
            $selectedUser = User::select('id', 'name', 'phone', 'last_seen',)
                ->findOrFail($userId);

            // Mesajları getir
            $messages = Message::where(function ($query) use ($userId) {
                $query->where('sender_id', Auth::id())
                    ->where('receiver_id', $userId);
            })->orWhere(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', Auth::id());
            })->with(['sender' => function ($query) {
                $query->select('id', 'name');
            }, 'receiver' => function ($query) {
                $query->select('id', 'name');
            }])->orderBy('created_at', 'asc')->get();

            // Gelen mesajları okundu olarak işaretle
            $unreadMessages = Message::where('sender_id', $userId)
                ->where('receiver_id', Auth::id())
                ->where('is_read', false)
                ->get();

            if ($unreadMessages->count() > 0) {
                foreach ($unreadMessages as $unreadMessage) {
                    $unreadMessage->update(['is_read' => true]);
                    broadcast(new MessageRead($unreadMessage))->toOthers();
                }
            }

            // Eğer bu kullanıcı contacts'ta yoksa ve size mesaj atmışsa, otomatik olarak "auto_added" statusünde ekle
            $existingContact = Contact::where('user_id', Auth::id())
                ->where('contact_id', $userId)
                ->first();

            if (!$existingContact && Message::where('sender_id', $userId)->where('receiver_id', Auth::id())->exists()) {
                Contact::create([
                    'user_id' => Auth::id(),
                    'contact_id' => $userId,
                    'name' => $selectedUser->name,
                    'status' => 'auto_added'
                ]);

                return redirect()->route('chats.index', $userId);
            }
        }

        return view('chats.index', compact('users', 'selectedUser', 'messages', 'normalContacts'));
    }

    public function sendMessage(Request $request)
    {
        Log::info('Send message request received', $request->all());

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        try {
            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $request->receiver_id,
                'message' => $request->message,
                'type' => 'text',
                'is_read' => false
            ]);

            // Alıcının contacts'ında yoksa, alıcı için "auto_added" contact oluştur
            $receiverContact = Contact::where('user_id', $request->receiver_id)
                ->where('contact_id', Auth::id())
                ->first();

            if (!$receiverContact) {
                Contact::create([
                    'user_id' => $request->receiver_id,
                    'contact_id' => Auth::id(),
                    'name' => Auth::user()->name,
                    'status' => 'auto_added'
                ]);
            }

            // İlişkileri yükle
            $message->load(['sender' => function ($query) {
                $query->select('id', 'name');
            }, 'receiver' => function ($query) {
                $query->select('id', 'name');
            }]);

            // Olayı yayınla
            broadcast(new MessageSent($message))->toOthers();

            Log::info('Message created and broadcasted', [
                'message_id' => $message->id,
                'sender_id' => $message->sender_id,
                'receiver_id' => $message->receiver_id
            ]);

            return response()->json([
                'status' => 'success',
                'message' => $message
            ]);
        } catch (\Exception $e) {
            Log::error('Message sending failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Mesaj gönderilemedi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markAsRead(Request $request, $messageId)
    {
        try {
            $message = Message::findOrFail($messageId);

            Log::info('MarkAsRead Attempt', [
                'message_id' => $messageId,
                'auth_user_id' => Auth::id(),
                'message_receiver_id' => $message->receiver_id,
                'message_sender_id' => $message->sender_id
            ]);

            // Sadece mesajın alıcısı okundu olarak işaretleyebilir
            if ($message->receiver_id !== Auth::id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized: You are not the receiver of this message'
                ], 403);
            }

            // Sadece okunmamış mesajları güncelle
            if (!$message->is_read) {
                $message->update(['is_read' => true]);

                // Okundu bilgisini göndericiye ilet
                broadcast(new MessageRead($message))->toOthers();

                Log::info('Message marked as read and broadcasted', [
                    'message_id' => $messageId,
                    'broadcast_to' => 'familyChat.' . $message->sender_id
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Message marked as read'
            ]);
        } catch (\Exception $e) {
            Log::error('Mark as read error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Server error'
            ], 500);
        }
    }

    public function markMultipleAsRead(Request $request)
    {
        try {
            $request->validate([
                'message_ids' => 'required|array',
                'message_ids.*' => 'exists:messages,id'
            ]);

            $messageIds = $request->message_ids;

            $messages = Message::whereIn('id', $messageIds)
                ->where('receiver_id', Auth::id())
                ->where('is_read', false)
                ->get();

            $updatedCount = 0;
            foreach ($messages as $message) {
                $message->update(['is_read' => true]);
                broadcast(new MessageRead($message))->toOthers();
                $updatedCount++;
            }

            Log::info('Multiple messages marked as read', [
                'count' => $updatedCount,
                'message_ids' => $messageIds
            ]);

            return response()->json([
                'status' => 'success',
                'message' => $updatedCount . ' messages marked as read',
                'count' => $updatedCount
            ]);
        } catch (\Exception $e) {
            Log::error('Mark multiple as read error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Server error'
            ], 500);
        }
    }

    public function typingStatus(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'is_typing' => 'required|boolean'
        ]);

        Log::info('User typing status', [
            'user_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'is_typing' => $request->is_typing
        ]);

        // Typing event'ini yayınla
        broadcast(new UserTyping(Auth::id(), $request->receiver_id, $request->is_typing))->toOthers();

        return response()->json(['status' => 'success']);
    }

    public function updateOnlineStatus(Request $request)
    {
        $request->validate([
            'is_online' => 'required|boolean'
        ]);

        $status = $request->is_online ? now() : null;
        Auth::user()->update(['last_seen' => $status]);

        // Event'i yayınla - toOthers() kullanmıyoruz çünkü tüm kullanıcılar görmeli
        broadcast(new UserOnlineStatus(Auth::user(), $request->is_online));

        return response()->json(['status' => 'success']);
    }
    // ChatController.php - setOfflineStatus metodunu düzeltin
    public function setOfflineStatus(Request $request)
    {
        try {
            $user = Auth::user();
            $user->update([
                'is_online' => false,
                'last_seen' => now()
            ]);

            // Pusher ile offline durumu yayınla
            broadcast(new UserOnlineStatus(Auth::user(), false));

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Offline status error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
    public function getOnlineStatuses()
    {
        // Son 2 dakika içinde online olan kullanıcıları getir
        $onlineUsers = User::where('last_seen', '>=', now()->subMinutes(2))
            ->pluck('id')
            ->toArray();

        return response()->json([
            'status' => 'success',
            'online_users' => $onlineUsers
        ]);
    }
    public function getMessages($userId)
    {
        $messages = Message::where(function ($query) use ($userId) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', Auth::id());
        })->with(['sender' => function ($query) {
            $query->select('id', 'name');
        }, 'receiver' => function ($query) {
            $query->select('id', 'name');
        }])->orderBy('created_at', 'asc')->get();

        return response()->json($messages);
    }

    public function getMissedMessages($userId, Request $request)
    {
        $lastMessageId = $request->get('last_message_id', 0);
        $checkMissed = $request->get('check_missed', false);

        Log::info('GetMissedMessages called', [
            'user_id' => $userId,
            'last_message_id' => $lastMessageId,
            'check_missed' => $checkMissed,
            'auth_user' => Auth::id()
        ]);

        $messages = Message::where(function ($query) use ($userId) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', Auth::id());
        });

        if ($checkMissed && $lastMessageId > 0) {
            $messages->where('id', '>', $lastMessageId);
        }

        $messages = $messages->orderBy('created_at', 'asc')
            ->with(['sender' => function ($query) {
                $query->select('id', 'name');
            }])
            ->get();

        Log::info('Missed messages found', ['count' => $messages->count()]);

        // Otomatik olarak gelen mesajları okundu olarak işaretle
        $unreadMessages = $messages->where('receiver_id', Auth::id())->where('is_read', false);
        if ($unreadMessages->count() > 0) {
            foreach ($unreadMessages as $unreadMessage) {
                $unreadMessage->update(['is_read' => true]);
                broadcast(new MessageRead($unreadMessage))->toOthers();
            }
        }

        return response()->json([
            'status' => 'success',
            'messages' => $messages
        ]);
    }

    public function syncMessages($userId)
    {
        try {
            // Tüm mesajları getir ve okunmamışları işaretle
            $messages = Message::where(function ($query) use ($userId) {
                $query->where('sender_id', Auth::id())
                    ->where('receiver_id', $userId);
            })->orWhere(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', Auth::id());
            })->with(['sender' => function ($query) {
                $query->select('id', 'name');
            }])->orderBy('created_at', 'asc')->get();

            // Alınan tüm mesajları okundu olarak işaretle
            $unreadMessages = $messages->where('receiver_id', Auth::id())->where('is_read', false);
            $messageIds = [];

            foreach ($unreadMessages as $unreadMessage) {
                $unreadMessage->update(['is_read' => true]);
                broadcast(new MessageRead($unreadMessage))->toOthers();
                $messageIds[] = $unreadMessage->id;
            }

            Log::info('Messages synced and marked as read', [
                'user_id' => $userId,
                'total_messages' => $messages->count(),
                'marked_read' => count($messageIds)
            ]);

            return response()->json([
                'status' => 'success',
                'messages' => $messages,
                'marked_message_ids' => $messageIds
            ]);
        } catch (\Exception $e) {
            Log::error('Sync messages error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Sync failed'
            ], 500);
        }
    }
}
