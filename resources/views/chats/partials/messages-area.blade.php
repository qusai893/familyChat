<div class="card-body p-0 position-relative flex-grow-1 d-flex flex-column">
    <div class="chat-messages-container" id="chatMessagesContainer">
        <div id="chatMessages" class="chat-messages">
            @foreach ($messages as $message)
                @include('chats.partials.message', ['message' => $message])
            @endforeach
        </div>
    </div>

    <!-- Chat Typing Indicator -->
    <div class="typing-indicator d-none align-items-center">
        <div class="typing-dots me-3">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <small class="text-muted fw-bold">{{ $selectedUser->name }} يكتب رسالة...</small>
    </div>
</div>
