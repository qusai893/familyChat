<div id="message-{{ $message->id }}"
     data-id="{{ $message->id }}"
     class="message {{ $message->sender_id == Auth::id() ? 'sent' : 'received' }} animate__animated animate__fadeInUp {{ $message->sender_id != Auth::id() && !$message->is_read ? 'unread' : '' }}">

    <div class="message-content">
        {{ $message->message }}
    </div>
    <div class="message-time">
        {{ $message->created_at->format('H:i') }}
        <span class="message-status">
            @if ($message->sender_id === Auth::id() && $message->is_read)
                <i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>
            @elseif($message->sender_id === Auth::id())
                <i class="bi bi-check text-muted ms-1" title="تم الإرسال"></i>
            @endif
        </span>
    </div>
</div>
